<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Adopts Spatie's native "teams" mode (config/permission.php team_foreign_key
     * = company_id) so role names are unique per company instead of globally —
     * today two companies can never both have a role named e.g. "Sales Manager".
     * Super Admin was moved off the role system entirely in the previous
     * migration (users.is_super_admin), so every remaining model_has_roles /
     * model_has_permissions row belongs to a user with a real company_id —
     * safe to backfill and make the column NOT NULL.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE roles DROP INDEX roles_name_guard_name_unique');
        DB::statement('ALTER TABLE roles ADD UNIQUE roles_company_id_name_guard_name_unique (company_id, name, guard_name)');

        // The role_id/permission_id foreign keys need *some* index covering
        // their column as its leftmost part; dropping the old primary key
        // (which was that index) fails with errno 150 unless the FK is
        // dropped first and re-added once the new primary key is in place.
        DB::statement('ALTER TABLE model_has_roles DROP FOREIGN KEY model_has_roles_role_id_foreign');
        DB::statement('ALTER TABLE model_has_roles ADD COLUMN company_id BIGINT UNSIGNED NULL AFTER role_id');
        DB::statement('
            UPDATE model_has_roles
            JOIN users ON users.id = model_has_roles.model_id AND model_has_roles.model_type = "App\\\\Models\\\\User"
            SET model_has_roles.company_id = users.company_id
        ');
        DB::statement('ALTER TABLE model_has_roles MODIFY company_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE model_has_roles DROP PRIMARY KEY');
        DB::statement('ALTER TABLE model_has_roles ADD PRIMARY KEY (company_id, role_id, model_id, model_type)');
        DB::statement('CREATE INDEX model_has_roles_team_foreign_key_index ON model_has_roles (company_id)');
        DB::statement('CREATE INDEX model_has_roles_role_id_index ON model_has_roles (role_id)');
        DB::statement('ALTER TABLE model_has_roles ADD CONSTRAINT model_has_roles_role_id_foreign FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE');

        DB::statement('ALTER TABLE model_has_permissions DROP FOREIGN KEY model_has_permissions_permission_id_foreign');
        DB::statement('ALTER TABLE model_has_permissions ADD COLUMN company_id BIGINT UNSIGNED NULL AFTER permission_id');
        DB::statement('
            UPDATE model_has_permissions
            JOIN users ON users.id = model_has_permissions.model_id AND model_has_permissions.model_type = "App\\\\Models\\\\User"
            SET model_has_permissions.company_id = users.company_id
        ');
        DB::statement('ALTER TABLE model_has_permissions MODIFY company_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE model_has_permissions DROP PRIMARY KEY');
        DB::statement('ALTER TABLE model_has_permissions ADD PRIMARY KEY (company_id, permission_id, model_id, model_type)');
        DB::statement('CREATE INDEX model_has_permissions_team_foreign_key_index ON model_has_permissions (company_id)');
        DB::statement('CREATE INDEX model_has_permissions_permission_id_index ON model_has_permissions (permission_id)');
        DB::statement('ALTER TABLE model_has_permissions ADD CONSTRAINT model_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE');

        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE model_has_roles DROP FOREIGN KEY model_has_roles_role_id_foreign');
        DB::statement('ALTER TABLE model_has_roles DROP INDEX model_has_roles_team_foreign_key_index');
        DB::statement('ALTER TABLE model_has_roles DROP INDEX model_has_roles_role_id_index');
        DB::statement('ALTER TABLE model_has_roles DROP PRIMARY KEY');
        DB::statement('ALTER TABLE model_has_roles ADD PRIMARY KEY (role_id, model_id, model_type)');
        DB::statement('ALTER TABLE model_has_roles DROP COLUMN company_id');
        DB::statement('ALTER TABLE model_has_roles ADD CONSTRAINT model_has_roles_role_id_foreign FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE');

        DB::statement('ALTER TABLE model_has_permissions DROP FOREIGN KEY model_has_permissions_permission_id_foreign');
        DB::statement('ALTER TABLE model_has_permissions DROP INDEX model_has_permissions_team_foreign_key_index');
        DB::statement('ALTER TABLE model_has_permissions DROP INDEX model_has_permissions_permission_id_index');
        DB::statement('ALTER TABLE model_has_permissions DROP PRIMARY KEY');
        DB::statement('ALTER TABLE model_has_permissions ADD PRIMARY KEY (permission_id, model_id, model_type)');
        DB::statement('ALTER TABLE model_has_permissions DROP COLUMN company_id');
        DB::statement('ALTER TABLE model_has_permissions ADD CONSTRAINT model_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE');

        DB::statement('ALTER TABLE roles DROP INDEX roles_company_id_name_guard_name_unique');
        DB::statement('ALTER TABLE roles ADD UNIQUE roles_name_guard_name_unique (name, guard_name)');
    }
};
