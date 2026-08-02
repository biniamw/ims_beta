<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Controls whether the Assign/Add Service therapist picker requires a
 * therapist to actually be punched in today before offering them —
 * punchedInTherapists() previously always inner-joined attendance_logs,
 * which meant "No punched-in therapist is available for this category."
 * with no way around it for spas that don't use attendance/punch-in
 * tracking at all. Default true preserves the existing behavior for
 * everyone already relying on it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('booking_time_settings') && !Schema::hasColumn('booking_time_settings', 'require_punch_in_therapist')) {
            Schema::table('booking_time_settings', function (Blueprint $table) {
                $table->boolean('require_punch_in_therapist')->default(true)->after('service_gap_minutes');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('booking_time_settings') && Schema::hasColumn('booking_time_settings', 'require_punch_in_therapist')) {
            Schema::table('booking_time_settings', function (Blueprint $table) {
                $table->dropColumn('require_punch_in_therapist');
            });
        }
    }
};
