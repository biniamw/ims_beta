<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration // 1. Use anonymous class for cleaner migrations
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();

            // 2. Use foreignId for cleaner relationship definitions
            $table->unsignedBigInteger('dn_appointment_id');
            $table->unsignedBigInteger('dn_patient_id');
            $table->unsignedBigInteger('doctor_id');
            // 3. Essential Case Data
            $table->string('case_no')->unique();
            $table->string('title');
            $table->text('description')->nullable();

            // 4. Time Tracking
            $table->date('start_date')->index(); // Added index for reporting
            $table->date('end_date')->nullable();

            // 5. Financials
            $table->decimal('total_estimated_cost', 15, 2)->default(0.00);
            // 6. Status and Flags (TinyInt is more efficient than Integer for status codes)
            $table->tinyInteger('priority')->default(0);
            $table->tinyInteger('status')->default(0)->index();
            $table->tinyInteger('old_status')->default(0);

            $table->timestamps();
            $table->softDeletes();

        });

        Schema::table('cases', function (Blueprint $table) {
            $table->foreign('dn_appointment_id')->references('id')->on('dn_appointments')->onDelete('cascade');
            $table->foreign('doctor_id')->references('id')->on('employes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
