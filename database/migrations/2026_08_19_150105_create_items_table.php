<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('item_type', ['product', 'service', 'package'])->default('service');
            $table->string('name');
            $table->string('sku')->nullable()->unique();
            $table->string('slug')->unique();
            $table->string('short_description')->nullable();
            $table->text('full_description')->nullable();
            $table->string('image')->nullable();
            $table->string('unit', 50)->default('unit');
            $table->decimal('base_price', 14, 2)->default(0);
            $table->decimal('cost_price', 14, 2)->nullable();
            $table->foreignId('tax_rate_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'status']);
            $table->index(['module_id', 'status']);
            $table->index(['company_id', 'status']);
            $table->index('item_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
