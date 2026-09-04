<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Super Admin transcends every company, so it can no longer be modeled
     * as a Spatie role once roles become team-scoped (see the next
     * migration) — a team-scoped role assignment requires a non-null
     * company_id, which a cross-company Super Admin can never have.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_super_admin')->default(false)->after('company_id');
        });

        $superAdminRoleId = DB::table('roles')->where('name', 'Super Admin')->value('id');

        if ($superAdminRoleId) {
            $superAdminUserIds = DB::table('model_has_roles')
                ->where('role_id', $superAdminRoleId)
                ->where('model_type', 'App\\Models\\User')
                ->pluck('model_id');

            DB::table('users')->whereIn('id', $superAdminUserIds)->update(['is_super_admin' => true]);

            DB::table('model_has_roles')
                ->where('role_id', $superAdminRoleId)
                ->where('model_type', 'App\\Models\\User')
                ->delete();
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_super_admin');
        });
    }
};
