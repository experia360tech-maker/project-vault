<?php

use App\BackendMonitor;
use App\Vault;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Str;

Artisan::command('vault:password', function (Vault $vault): int {
    if ($vault->hasAdmin()) {
        $this->error('The MongoDB admin is active. The legacy password file cannot change this login.');

        return 1;
    }
    $password = $this->secret('New owner password (12+ characters)');
    if (! is_string($password) || mb_strlen($password) < 12 || strlen($password) > 72 || $password !== $this->secret('Repeat password')) {
        $this->error('Passwords must match and contain 12+ characters, up to 72 bytes.');

        return 1;
    }
    $file = config('services.vault.owner', storage_path('app/private/owner.hash'));
    file_put_contents($file, Hash::make($password), LOCK_EX);
    chmod($file, 0600);
    $this->info('Owner password set.');

    return 0;
});
Artisan::command('vault:examples', function (Vault $vault): void {
    foreach (['Shopsy Bazzar' => 'ecom', 'Trendora' => 'trendora', 'Vibe Loom' => 'vibeloom', 'Clerla' => 'clerla', 'Chroma Beauty' => 'chroma', 'Glowora' => 'glowerora', 'Style Collective' => 'stylecollective', 'Modora' => 'modora'] as $name => $domain) {
        $accounts = [];
        foreach (['Super Admin' => 'admin', 'Vendor' => 'vendor', 'Customer' => 'customer'] as $role => $login) {
            $accounts[(string) Str::uuid()] = ['role' => $role, 'login' => "$login@$domain.test", 'password' => null];
        }
        $vault->save('sample-'.$domain, compact('name', 'accounts'));
    }
    $this->info('Sample projects added. Existing entries preserved.');
});

Schedule::call(fn () => app(BackendMonitor::class)->scheduleDue())->name('vault:scheduled-wakes')->everyMinute();
Schedule::call(fn () => app(BackendMonitor::class)->process())->name('vault:check-backends')->everyTwoSeconds();
