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
        Schema::table('dn_appointments', function (Blueprint $table) {
            // Add columns after visiting_type
            $table->tinyInteger('appointment_mode')->default(0)->after('visiting_type')->comment('0: In-person, 1: Online, 2: Phone, 3: Video Call');
            $table->tinyInteger('checking_type')->default(0)->after('appointment_mode')->comment('0: New Patient, 1: Follow-up, 2: Emergency, 3: Routine Checkup, 4: Consultation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            $table->dropColumn(['appointment_mode', 'checking_type']);
        });
    }
};
