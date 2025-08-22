<?php

// database/migrations/xxxx_xx_xx_create_services_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // PL001, LB001, dst
            $table->string('name');
            $table->string('category'); // Poliklinik, Pemeriksaan, dll
            $table->text('description')->nullable();
            $table->integer('price'); // disimpan dalam bentuk integer: 50000
            $table->integer('duration'); // dalam menit
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('services');
    }
};