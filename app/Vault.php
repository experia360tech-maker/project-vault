<?php

namespace App;

use Illuminate\Support\Facades\Crypt;
use MongoDB\Client;
use MongoDB\Collection;

class Vault
{
    private Collection $projects;

    private Collection $parents;

    public function __construct()
    {
        $client = (new Client(config('services.vault.uri'), ['serverSelectionTimeoutMS' => 3000]));
        $this->projects = $client->selectCollection(config('services.vault.database'), 'projects');
        $this->parents = $client->selectCollection(config('services.vault.database'), 'parents');
    }

    public static function fingerprint(): string
    {
        return hash('sha256', config('services.vault.email').'|'.self::owner());
    }

    public static function owner(): string
    {
        $file = config('services.vault.owner', storage_path('app/private/owner.hash'));

        return is_file($file) ? trim(file_get_contents($file)) : '';
    }

    private function decode(object $row): array
    {
        return ['id' => $row->_id, 'version' => $row->version] + json_decode(Crypt::decryptString($row->payload), true, flags: JSON_THROW_ON_ERROR)
            + ['parent' => str_starts_with($row->_id, 'sample-') ? 'Ecommerce' : 'General'];
    }

    public function groups(array $projects): array
    {
        $groups = [];
        foreach ($projects as $site) {
            $key = self::groupKey($site);
            $groups[$key] ??= ['name' => $site['parent'], 'count' => 0, 'version' => 0];
            $groups[$key]['count']++;
        }
        foreach ($this->parents->find() as $row) {
            $groups[$row->_id] = ['name' => Crypt::decryptString($row->name), 'count' => $groups[$row->_id]['count'] ?? 0, 'version' => $row->version];
        }

        return collect($groups)->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->all();
    }

    public static function groupKey(array $site): string
    {
        return $site['parent_id'] ?? hash('sha256', $site['parent']);
    }

    public function writeGroup(string $key, string $name, int $version): void
    {
        $values = ['name' => Crypt::encryptString($name), 'version' => $version + 1];
        if (! $version) {
            abort_unless($this->parents->updateOne(['_id' => $key], ['$setOnInsert' => $values], ['upsert' => true])->getUpsertedCount(), 409);

            return;
        }
        abort_unless($this->parents->updateOne(['_id' => $key, 'version' => $version], ['$set' => $values])->getMatchedCount(), 409);
    }

    public function all(): array
    {
        return collect($this->projects->find()->toArray())->map(fn (object $row): array => $this->decode($row))->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values()->all();
    }

    public function find(string $id): array
    {
        $row = $this->projects->findOne(['_id' => $id]);
        abort_unless($row, 404);

        return $this->decode($row);
    }

    public function save(string $id, array $data, ?int $version = null): void
    {
        $fields = ['payload' => Crypt::encryptString(json_encode($data, JSON_THROW_ON_ERROR)), 'version' => ($version ?? 0) + 1];
        if ($version === null) {
            $this->projects->updateOne(['_id' => $id], ['$setOnInsert' => $fields], ['upsert' => true]);

            return;
        }
        abort_unless($this->projects->updateOne(['_id' => $id, 'version' => $version], ['$set' => $fields])->getMatchedCount(), 409);
    }

    public function delete(string $id, int $version): void
    {
        abort_unless($this->projects->deleteOne(['_id' => $id, 'version' => $version])->getDeletedCount(), 409);
    }
}
