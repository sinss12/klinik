<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('doctor_id');
            $table->string('day'); // Senin, Selasa, dst
            $table->time('start_time');
            $table->time('end_time');
            $table->string('polyclinic');
            $table->integer('quota');
            $table->enum('status', ['Aktif', 'Tidak Aktif', 'Cuti'])->default('Aktif');
            $table->timestamps();

            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('schedules');
    }
};