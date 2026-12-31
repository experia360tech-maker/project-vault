<?php

namespace App;

use Illuminate\Support\Facades\Crypt;
use MongoDB\Client;
use MongoDB\Collection;
use MongoDB\Database;

class Vault
{
    private Collection $projects;

    private Collection $parents;

    private Collection $admins;

    public readonly Database $database;

    public function __construct()
    {
        $uri = config('services.vault.uri');
        $options = ['serverSelectionTimeoutMS' => 6000];
        $caFile = ini_get('openssl.cafile');
        if (str_starts_with($uri, 'mongodb+srv://') && $caFile && is_readable($caFile) && stripos($uri, 'tlsCAFile=') === false) {
            $options['tlsCAFile'] = $caFile;
        }
        $this->database = (new Client($uri, $options))->selectDatabase(config('services.vault.database'));
        $this->projects = $this->database->selectCollection('projects');
        $this->parents = $this->database->selectCollection('parents');
        $this->admins = $this->database->selectCollection('vault_admins');
    }

    public function hasAdmin(): bool
    {
        return $this->admins->findOne(['_id' => 'owner'], ['projection' => ['_id' => 1]]) !== null;
    }

    public function createAdmin(string $email, #[\SensitiveParameter] string $hash): bool
    {
        return $this->admins->updateOne(['_id' => 'owner'], ['$setOnInsert' => [
            'email' => $email, 'password_hash' => $hash, 'role' => 'super_admin', 'created_at' => now()->timestamp,
        ]], ['upsert' => true])->getUpsertedCount() === 1;
    }

    /** @return array{email:string,hash:string,fingerprint:string} */
    public function owner(): array
    {
        $admin = $this->admins->findOne(['_id' => 'owner']);
        if ($admin !== null) {
            $email = $admin->email;
            $hash = $admin->password_hash;
        } else {
            $file = config('services.vault.owner', storage_path('app/private/owner.hash'));
            $email = config('services.vault.email');
            $hash = is_file($file) ? trim(file_get_contents($file)) : '';
        }

        return ['email' => $email, 'hash' => $hash, 'fingerprint' => hash('sha256', $email.'|'.$hash)];
    }

    /** @return array{email:string,hash:string,fingerprint:string}|null */
    public function viewer(): ?array
    {
        $viewer = $this->admins->findOne(['_id' => 'viewer', 'role' => 'viewer']);
        if (! $viewer || ($viewer->blocked ?? false)) {
            return null;
        }

        return [
            'email' => $viewer->email,
            'hash' => $viewer->password_hash,
            'fingerprint' => hash('sha256', 'viewer|'.$viewer->email.'|'.$viewer->password_hash.'|'.($viewer->access_version ?? 0)),
        ];
    }

    /** @return array{email:string,blocked:bool}|null */
    public function viewerAccess(): ?array
    {
        $viewer = $this->admins->findOne(
            ['_id' => 'viewer', 'role' => 'viewer'],
            ['projection' => ['email' => 1, 'blocked' => 1]]
        );

        return $viewer ? ['email' => $viewer->email, 'blocked' => $viewer->blocked ?? false] : null;
    }

    public function setViewerBlocked(bool $blocked): void
    {
        $result = $this->admins->updateOne(
            ['_id' => 'viewer', 'role' => 'viewer', 'blocked' => ['$ne' => $blocked]],
            ['$set' => ['blocked' => $blocked], '$inc' => ['access_version' => 1]]
        );
        abort_unless($result->getMatchedCount(), 409);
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
            $details = isset($row->details) ? json_decode(Crypt::decryptString($row->details), true, flags: JSON_THROW_ON_ERROR) : [];
            $groups[$row->_id] = $details + ['name' => Crypt::decryptString($row->name), 'notes' => isset($row->notes) ? Crypt::decryptString($row->notes) : null, 'count' => $groups[$row->_id]['count'] ?? 0, 'version' => $row->version];
        }

        return collect($groups)->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->all();
    }

    public static function groupKey(array $site): string
    {
        return $site['parent_id'] ?? hash('sha256', $site['parent']);
    }

    /** @param array{github?: ?string, domain_expiry?: ?string, hosting_expiry?: ?string} $details */
    public function writeGroup(string $key, string $name, int $version, ?string $notes, array $details): void
    {
        $values = ['details' => Crypt::encryptString(json_encode($details, JSON_THROW_ON_ERROR)), 'name' => Crypt::encryptString($name), 'notes' => $notes === null ? null : Crypt::encryptString($notes), 'version' => $version + 1];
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
