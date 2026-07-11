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
        Schema::create('radiography_requests', function (Blueprint $table) {
            $table->id();
            // Foreign Key Constraint
            $table->foreignId('dn_appointment_id')
                ->constrained('dn_appointments') // Assumes your appointment table is 'dn_appointments'
                ->onDelete('cascade'); // Ensures requests are deleted if appointment is deleted
            // Radiography Specific Fields
            $table->unsignedBigInteger('radiologist_id')->nullable(); // Foreign key to doctors/users table
            $table->string('room_number')->nullable();
            $table->string('examination_type')->nullable(); // Panoramic, CBCT, IOPTA, etc.
            $table->text('request_notes')->nullable(); // Content from the CKEditor
            $table->text('dental_chart_data')->nullable(); // Selected teeth string (e.g., "1-2/P 1-1/P")
            $table->string('priority')->nullable();
            $table->date('examination_date')->nullable();

            // Foreign Key Index for Radiologist
            $table->foreign('radiologist_id')
                ->references('id')
                ->on('employes') // Assuming a 'doctors' or 'users' table holds radiologist info
                ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radiography_requests');
    }
};
