<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class SyncRoles extends Command
{
    protected $signature = 'roles:sync';

    protected $description = 'Create roles and promote the configured engineer/master accounts (run by an operator, not on web requests)';

    public function handle(): int
    {
        foreach (config('roles.all') as $name) {
            Role::findOrCreate($name, 'web');
        }

        $promote = function (string $email, string $role): void {
            $user = User::where('email', $email)->first();

            if (! $user) {
                $this->warn("No account for {$email} yet; register it, then run this command again.");
                return;
            }

            $user->syncRoles([$role]);

            // Operator-designated admins are trusted: mark their email verified
            // so the `verified` middleware does not lock them out.
            if (! $user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }

            $this->info("{$email} -> {$role}");
        };

        if ($engineer = config('roles.engineer_email')) {
            $promote($engineer, 'engineer');
        }

        foreach (config('roles.master_emails') as $email) {
            if ($email !== config('roles.engineer_email')) {
                $promote($email, 'master');
            }
        }

        return self::SUCCESS;
    }
}
