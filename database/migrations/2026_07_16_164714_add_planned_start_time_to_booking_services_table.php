<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Separate from service_start_time (set only when Start Service actually
 * runs, driving the "In Service" status) — this is the time staff pick
 * while Assigning a therapist/floor/room, so a service can be scheduled
 * ahead of time without the row showing as "In Service" before it really
 * begins. Also what assignTherapistToBookingService() checks the 30-minute
 * gap against for the same therapist.
 */
class AddPlannedStartTimeToBookingServicesTable extends Migration
{
    public function up()
    {
        Schema::table('booking_services', function (Blueprint $table) {
            $table->time('planned_start_time')->nullable()->after('service_time');
        });
    }

    public function down()
    {
        Schema::table('booking_services', function (Blueprint $table) {
            $table->dropColumn('planned_start_time');
        });
    }
}
