<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    private const MODULES = [
        'company', 'customer', 'category', 'module', 'item', 'customfield',
        'taxrate', 'quotationtemplate', 'termscondition', 'quotation', 'pos',
        'followup', 'salesorder', 'invoice', 'payment', 'receipt', 'expense',
        'user', 'role', 'activity-log', 'report', 'settings',
    ];

    public function run(): void
    {
        Cache::forget('spatie.permission.cache');

        $permissions = [];

        foreach (self::MODULES as $module) {
            foreach (['view', 'create', 'edit', 'delete'] as $action) {
                $permissions[] = "$module.$action";
            }
        }

        $permissions = array_merge($permissions, [
            'quotation.send', 'quotation.download', 'quotation.accept', 'quotation.reject',
        ]);

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());

        $manager = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $manager->syncPermissions($this->permissionsFor([
            'company' => ['view'],
            'customer' => ['view', 'create', 'edit'],
            'category' => ['view', 'create', 'edit'],
            'module' => ['view', 'create', 'edit'],
            'item' => ['view', 'create', 'edit'],
            'customfield' => ['view', 'create', 'edit'],
            'taxrate' => ['view'],
            'quotationtemplate' => ['view'],
            'termscondition' => ['view', 'create', 'edit'],
            'quotation' => ['view', 'create', 'edit', 'send', 'download'],
            'pos' => ['view', 'create'],
            'followup' => ['view', 'create', 'edit'],
            'salesorder' => ['view', 'create', 'edit'],
            'invoice' => ['view', 'create', 'edit'],
            'expense' => ['view', 'create', 'edit'],
            'report' => ['view'],
        ]));

        $sales = Role::firstOrCreate(['name' => 'Sales', 'guard_name' => 'web']);
        $sales->syncPermissions($this->permissionsFor([
            'customer' => ['view', 'create', 'edit'],
            'category' => ['view'],
            'module' => ['view'],
            'item' => ['view'],
            'quotation' => ['view', 'create', 'edit', 'send', 'download'],
            'pos' => ['view', 'create'],
            'followup' => ['view', 'create', 'edit'],
            'salesorder' => ['view'],
            'invoice' => ['view'],
        ]));

        $accountant = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);
        $accountant->syncPermissions($this->permissionsFor([
            'customer' => ['view'],
            'taxrate' => ['view'],
            'quotation' => ['view', 'download'],
            'salesorder' => ['view'],
            'invoice' => ['view', 'create', 'edit'],
            'payment' => ['view', 'create'],
            'receipt' => ['view'],
            'expense' => ['view', 'create', 'edit', 'delete'],
            'report' => ['view'],
        ]));

        $viewer = Role::firstOrCreate(['name' => 'Viewer', 'guard_name' => 'web']);
        $viewer->syncPermissions($this->permissionsFor([
            'company' => ['view'],
            'customer' => ['view'],
            'category' => ['view'],
            'module' => ['view'],
            'item' => ['view'],
            'quotation' => ['view'],
            'followup' => ['view'],
            'salesorder' => ['view'],
            'invoice' => ['view'],
            'payment' => ['view'],
            'receipt' => ['view'],
            'expense' => ['view'],
            'report' => ['view'],
        ]));
    }

    private function permissionsFor(array $map): array
    {
        $names = [];

        foreach ($map as $module => $actions) {
            foreach ($actions as $action) {
                $names[] = "$module.$action";
            }
        }

        return $names;
    }
}
