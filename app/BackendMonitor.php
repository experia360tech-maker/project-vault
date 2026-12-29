<?php

namespace App;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use MongoDB\Client;
use MongoDB\Collection;
use Psr\Http\Message\ResponseInterface;
use Throwable;

class BackendMonitor
{
    private Collection $checks;

    private Collection $schedules;

    public function __construct(private Vault $vault)
    {
        $database = (new Client(config('services.vault.uri'), ['serverSelectionTimeoutMS' => 3000]))
            ->selectDatabase(config('services.vault.database'));
        $this->checks = $database->selectCollection('backend_checks');
        $this->schedules = $database->selectCollection('backend_schedules');
    }

    public static function endpoint(array $site): ?string
    {
        $url = $site['backend']['url'] ?? '';
        $path = $site['health_path'] ?? '/api/v1/health';
        $host = config('services.vault.abasthan_host');
        if (is_string($host) && preg_match('~\A[a-z0-9][a-z0-9-]*\.abasthan\.app\z~', $host)
            && rtrim($url, '/') === 'https://'.$host && $path === '/api/v1/health') {
            return 'https://'.$host.$path;
        }

        if (! preg_match('~\A(https://[a-z0-9][a-z0-9-]*\.onrender\.com)(?:/[^?#]*)?\z~i', $url, $matches)
            || ! preg_match('~\A/(?:[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*)?\z~', $path)) {
            return null;
        }

        return $matches[1].$path;
    }

    public function schedule(string $group, array $data): void
    {
        $this->schedules->updateOne(['_id' => $group], ['$set' => $data], ['upsert' => true]);
    }

    public function settings(string $group): array
    {
        $row = $this->schedules->findOne(['_id' => $group]);

        $heartbeat = $this->schedules->findOne(['_id' => 'worker-heartbeat']);

        return ['lastSeen' => $heartbeat->lastSeen ?? null, 'enabled' => $row->enabled ?? false, 'times' => (array) ($row->times ?? ['09:55']), 'days' => (array) ($row->days ?? [1, 2, 3, 4, 5])];
    }

    public function request(array $sites, string $mode): int
    {
        $count = 0;
        foreach ($sites as $site) {
            $url = self::endpoint($site);
            if (! $url) {
                continue;
            }
            $key = ['_id' => $site['id']];
            $this->checks->updateOne($key, ['$setOnInsert' => ['history' => []]], ['upsert' => true]);
            $result = $this->checks->updateOne($key + ['$or' => [['queued' => null], ['queued' => ['$lt' => now()->timestamp - 180]]]], ['$unset' => ['retryAt' => 1], '$set' => ['queued' => now()->timestamp, 'mode' => $mode, 'target' => hash('sha256', $url)]]);
            $count += $result->getModifiedCount();
        }

        return $count;
    }

    public function status(array $sites): array
    {
        $rows = [];
        foreach ($this->checks->find(['_id' => ['$in' => array_column($sites, 'id')]]) as $row) {
            $rows[$row->_id] = $row;
        }
        $status = [];
        foreach ($sites as $site) {
            $id = $site['id'];
            $row = $rows[$id] ?? null;
            $url = self::endpoint($site);
            $target = hash('sha256', $url ?? '');
            $pending = ($row->target ?? null) === $target && isset($row->queued);
            $expired = $pending && $row->queued < now()->timestamp - 180;
            $history = [];
            foreach ($row->history ?? [] as $entry) {
                if ($entry->target === $target) {
                    $history[] = ['time' => $entry->time, 'code' => $entry->code, 'ms' => $entry->ms, 'mode' => $entry->mode, 'ok' => $entry->ok, 'error' => $entry->error ?? null];
                }
            }
            $status[$id] = ['available' => $url !== null, 'pending' => $pending && ! $expired, 'expired' => $expired, 'retrying' => $pending && isset($row->retryAt), 'history' => $history];
        }

        return $status;
    }

    public function scheduleDue(): void
    {
        $time = now('Asia/Kolkata');
        $this->schedules->updateOne(['_id' => 'worker-heartbeat'], ['$set' => ['lastSeen' => $time->timestamp]], ['upsert' => true]);
        foreach ($this->schedules->find(['enabled' => true, 'times' => $time->format('H:i'), 'days' => $time->dayOfWeekIso]) as $schedule) {
            $sites = array_filter($this->vault->all(), fn (array $site): bool => Vault::groupKey($site) === $schedule->_id && ($site['scheduled'] ?? true));
            if (Cache::add('vault:due:'.$schedule->_id.':'.$time->format('YmdHi'), true, 120)) {
                $this->request($sites, 'scheduled');
            }
        }
    }

    private function failureReason(?Throwable $failure): string
    {
        $message = $failure?->getMessage() ?? '';

        return match (true) {
            str_contains($message, 'cURL error 28:') => 'Timed out',
            str_contains($message, 'cURL error 6:') => 'DNS lookup failed',
            str_contains($message, 'cURL error 7:') => 'Connection failed',
            str_contains($message, 'cURL error 60:') => 'Certificate error',
            $failure?->getPrevious() instanceof \LengthException => 'Response too large',
            $failure instanceof \InvalidArgumentException => 'Monitor configuration error',
            default => 'No response',
        };
    }

    public function process(): void
    {
        Cache::lock('vault:monitor:worker', 110)->get(function (): void {
            $batch = [];
            foreach ($this->checks->find(['queued' => ['$gte' => now()->timestamp - 180], '$or' => [['retryAt' => null], ['retryAt' => ['$lte' => now()->timestamp]]]], ['limit' => 10, 'sort' => ['queued' => 1]]) as $row) {
                $batch[$row->_id] = $row;
            }
            if (! $batch) {
                return;
            }
            $sites = array_column($this->vault->all(), null, 'id');
            $urls = [];
            foreach ($batch as $id => $row) {
                $url = self::endpoint($sites[$id] ?? []);
                if (! $url || hash('sha256', $url) !== $row->target) {
                    $this->checks->updateOne(['_id' => $id, 'queued' => $row->queued], ['$unset' => ['queued' => 1]]);

                    continue;
                }
                $urls[$id] = $url;
            }
            if (! $urls) {
                return;
            }
            $results = Http::pool(function (Pool $pool) use ($urls, $batch): void {
                foreach ($urls as $id => $url) {
                    $pool->as($id)->acceptJson()->withoutRedirecting()->connectTimeout(6)
                        ->timeout($batch[$id]->mode === 'check' ? 10 : 75)
                        ->withOptions([
                            'on_headers' => static function (ResponseInterface $response): void {
                                if ((int) $response->getHeaderLine('Content-Length') > 262144) {
                                    throw new \LengthException('Health response too large');
                                }
                            },
                        ])
                        ->get($url);
                }
            });
            foreach ($urls as $id => $url) {
                $result = $results[$id] ?? null;
                $response = $result instanceof Response ? $result : null;
                $row = $batch[$id];
                $error = match (true) {
                    ! $response => $this->failureReason($result instanceof Throwable ? $result : null),
                    $response->status() === 502 && $response->header('x-render-routing') === 'no-deploy' => 'Render: no deployment',
                    default => null,
                };
                $entry = [
                    'target' => $row->target,
                    'mode' => $row->mode,
                    'time' => now()->timestamp,
                    'code' => $response?->status(),
                    'ok' => $response?->successful() ?? false,
                    'error' => $error,
                    'ms' => $response ? (int) round(($response->handlerStats()['total_time'] ?? 0) * 1000) : null,
                ];
                $retry = $row->mode !== 'check' && ! isset($row->retryAt) && in_array($entry['code'], [502, 503, 504], true);
                $update = $retry
                    ? ['$set' => ['retryAt' => now()->timestamp + 30, 'queued' => now()->timestamp]]
                    : ['$unset' => ['queued' => 1, 'retryAt' => 1]];
                $update['$push'] = ['history' => ['$each' => [$entry], '$position' => 0, '$slice' => 10]];
                $this->checks->updateOne(['_id' => $id, 'queued' => $row->queued], $update);
            }
        });
    }
}
