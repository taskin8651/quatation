<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'company_id' => null,
                'status' => true,
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->syncRoles(['Super Admin']);

        $company = Company::where('name', 'Demo IT Solutions')->first();

        $admin = User::firstOrCreate(
            ['email' => 'admin@demoitsolutions.test'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'company_id' => $company?->id,
                'status' => true,
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['Admin']);
    }
}
