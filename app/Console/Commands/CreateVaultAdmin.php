<?php

namespace App\Console\Commands;

use App\Vault;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

#[Signature('vault:create-admin {email? : Defaults to the configured owner email}')]
#[Description('Create the first Project Vault super admin in MongoDB without replacing an existing account')]
class CreateVaultAdmin extends Command
{
    public function handle(Vault $vault): int
    {
        $email = strtolower(trim($this->argument('email') ?? config('services.vault.email')));
        if (Validator::make(['email' => $email], ['email' => 'required|email:rfc|max:254'])->fails()) {
            $this->error('Enter a valid email address.');

            return self::FAILURE;
        }
        if ($vault->hasAdmin()) {
            $this->error('A super admin already exists. Nothing changed.');

            return self::FAILURE;
        }
        $password = $this->secret('New super-admin password', false);
        if (! is_string($password) || mb_strlen($password) < 12 || strlen($password) > 72 || str_contains($password, chr(0))) {
            $this->error('Use at least 12 characters and at most 72 bytes.');

            return self::FAILURE;
        }
        if ($password !== $this->secret('Confirm password', false)) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }
        if (! $vault->createAdmin($email, Hash::make($password))) {
            $this->error('A super admin already exists. Nothing changed.');

            return self::FAILURE;
        }
        $this->info('Super admin created for '.$email);

        return self::SUCCESS;
    }
}
