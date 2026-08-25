<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_fields', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('name');
            $table->enum('field_type', [
                'text', 'number', 'decimal', 'textarea', 'select', 'multiselect',
                'radio', 'checkbox', 'date', 'file', 'boolean',
            ])->default('text');
            $table->boolean('is_required')->default(false);
            $table->string('default_value')->nullable();
            $table->string('help_text')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_fields');
    }
};
