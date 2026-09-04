<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates (or re-flags) the one system-wide Super Admin. It's a plain
     * `is_super_admin` column, not a Spatie role — roles are team/company
     * scoped, and Super Admin has no company. The password is never
     * hardcoded: it's read from SUPER_ADMIN_PASSWORD when set, otherwise a
     * random one is generated and printed once so it can never end up as a
     * known, guessable default in a live database.
     */
    public function run(): void
    {
        $email = env('SUPER_ADMIN_EMAIL', 'superadmin@example.com');

        $superAdmin = User::firstWhere('email', $email);

        if ($superAdmin) {
            $superAdmin->forceFill(['is_super_admin' => true])->save();

            return;
        }

        $password = env('SUPER_ADMIN_PASSWORD') ?: Str::password(20);

        User::create([
            'name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'company_id' => null,
            'status' => true,
            'is_super_admin' => true,
            'email_verified_at' => now(),
        ]);

        if (! env('SUPER_ADMIN_PASSWORD')) {
            $this->command?->warn("Super Admin created — email: {$email} / password: {$password} (save this now, it will not be shown again; change it after first login).");
        }
    }
}
