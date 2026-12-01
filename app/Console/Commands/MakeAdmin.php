<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'ecobaboy:make-admin {email} {name=Administrator}';

    protected $description = 'Create (or update) an LGU admin account with a password you choose';

    public function handle(): int
    {
        $email = $this->argument('email');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('That is not a valid email address.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (min 10 characters)');
        if (strlen((string) $password) < 10) {
            $this->error('Password must be at least 10 characters.');

            return self::FAILURE;
        }
        if ($password !== $this->secret('Confirm password')) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }

        User::updateOrCreate(['email' => $email], [
            'name' => $this->argument('name'),
            'password' => $password,
            'role' => 'admin',
            'barangay' => 'Municipal Office',
        ]);
        $this->info("Admin account ready for {$email}.");

        return self::SUCCESS;
    }
}
