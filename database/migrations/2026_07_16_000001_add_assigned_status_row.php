<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * booking.php uses bookings.statuses_id = 28 for the "Assigned" step
 * (therapist/floor/room staged, service not started yet — see
 * assignTherapistToBookingService()), but unlike ids 16/17/19/20 (which at
 * least predate this table's real rows), 28 never had a corresponding
 * `statuses` row at all — status_id 16-27 are "virtual" IDs the booking
 * flow invents and displays via bookings.booking_status_label instead of
 * a real join, but 28 is new enough it's worth registering properly here
 * rather than adding to that pile.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('statuses')) {
            return;
        }

        if (DB::table('statuses')->where('id', 28)->exists()) {
            return;
        }

        DB::table('statuses')->insert([
            'id' => 28,
            'StatusName' => 'Assigned',
            'IsActive' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('statuses')) {
            return;
        }

        DB::table('statuses')->where('id', 28)->where('StatusName', 'Assigned')->delete();
    }
};
