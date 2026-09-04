<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteSuperAdmin extends Command
{
    protected $signature = 'user:promote-super-admin {email}';

    protected $description = 'Grant an existing user cross-company Super Admin access';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error("No user found with email [{$this->argument('email')}].");

            return self::FAILURE;
        }

        $user->forceFill(['is_super_admin' => true])->save();

        $this->info("{$user->email} is now a Super Admin.");

        return self::SUCCESS;
    }
}
