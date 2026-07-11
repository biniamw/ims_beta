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
        Schema::create('dn_treatments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dn_appointment_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['chief_complaint', 'clinical_finding', 'diagnosis', 'treatment_plan', 'notes']);
            $table->text('content')->nullable();
            $table->enum('recommended_treatment', [
                'filling', 'root_canal', 'extraction', 'crown', 'bridge',
                'denture', 'cleaning', 'whitening', 'other'
            ])->nullable();
            $table->enum('agreed_treatment', [
                'filling', 'root_canal', 'extraction', 'crown', 'bridge',
                'denture', 'cleaning', 'whitening', 'other'
            ])->nullable();
            $table->json('dental_chart_data')->nullable();
            $table->timestamps();

            // Index for better performance
            $table->index(['dn_appointment_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dn_treatments');
    }
};
