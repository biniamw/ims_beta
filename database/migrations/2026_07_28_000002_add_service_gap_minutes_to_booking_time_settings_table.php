<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Separate from segment_minutes (which slices the booking table's own
 * time-column grid) — this is the minimum gap enforced between two
 * services for the same therapist, checked in
 * Booking\booking.php::assignTherapistToBookingService(). Was briefly
 * reusing segment_minutes for this, which conflated two unrelated
 * settings; this gives it its own column, with its own free 1-100 range
 * instead of segment_minutes' fixed slot-size options.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('booking_time_settings') && !Schema::hasColumn('booking_time_settings', 'service_gap_minutes')) {
            Schema::table('booking_time_settings', function (Blueprint $table) {
                $table->unsignedInteger('service_gap_minutes')->default(30)->after('segment_minutes');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('booking_time_settings') && Schema::hasColumn('booking_time_settings', 'service_gap_minutes')) {
            Schema::table('booking_time_settings', function (Blueprint $table) {
                $table->dropColumn('service_gap_minutes');
            });
        }
    }
};
