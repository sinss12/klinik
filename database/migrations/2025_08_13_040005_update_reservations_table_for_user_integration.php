<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Menambah kolom untuk integrasi dengan sistem patient
            $table->unsignedBigInteger('patient_id')->nullable()->after('id');
            $table->string('created_by')->default('admin')->after('status');
            $table->date('birth_date')->nullable()->after('phone');
            $table->string('medical_record', 50)->nullable()->after('birth_date');
            
            // Menambah foreign key jika tabel patients sudah ada
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('set null');
            
            // Menambah index untuk performa
            $table->index(['doctor_id', 'reservation_datetime']);
            $table->index('created_by');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropIndex(['doctor_id', 'reservation_datetime']);
            $table->dropIndex(['created_by']);
            $table->dropIndex(['status']);
            
            $table->dropColumn([
                'patient_id',
                'created_by',
                'birth_date',
                'medical_record'
            ]);
        });
    }
};