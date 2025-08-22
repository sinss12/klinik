<?php

// database/migrations/xxxx_xx_xx_create_doctors_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('str_number')->unique(); // STR123456
            $table->string('name');
            $table->string('specialization');
            $table->string('phone');
            $table->string('email');
            $table->string('schedule')->nullable(); // Misal: "Sen-Jum: 08:00-12:00"
            $table->enum('status', ['Aktif', 'Tidak Aktif', 'Cuti'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('doctors');
    }
};