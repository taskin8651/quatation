<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_custom_fields', function (Blueprint $table) {
            $table->id();
            $table->morphs('fieldable'); // Category | Module | Item
            $table->foreignId('custom_field_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_required_override')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['fieldable_type', 'fieldable_id', 'custom_field_id'], 'item_custom_fields_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_custom_fields');
    }
};
