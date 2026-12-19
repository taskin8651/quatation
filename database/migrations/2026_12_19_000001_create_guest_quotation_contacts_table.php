<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_quotation_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 16);
            $table->string('email', 254);
            $table->unique(['email', 'phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_quotation_contacts');
    }
};
