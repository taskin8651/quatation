<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->unique(['company_id', 'slug']);
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->unique(['company_id', 'slug']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropUnique(['sku']);
            $table->unique(['company_id', 'slug']);
            $table->unique(['company_id', 'sku']);
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'slug']);
            $table->unique('slug');
        });

        Schema::table('modules', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'slug']);
            $table->unique('slug');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'slug']);
            $table->dropUnique(['company_id', 'sku']);
            $table->unique('slug');
            $table->unique('sku');
        });
    }
};
