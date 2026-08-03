<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cancelling a booking (bookings.statuses_id = 26) cancels every service on
 * it at once — there was no way to cancel just one service on a multi-
 * service booking without touching the others. This gives booking_services
 * its own per-row cancelled state, independent of the booking's shared
 * status, for Manage Assignment's per-row "Cancel Service" action.
 *
 * A cancelled row is NOT deleted (unlike removeBookingService(), which only
 * ever applies to a not-yet-assigned row added after check-in) — its
 * history/ticket stays intact, it's just excluded from "still active"
 * checks (therapist availability, gap checks) and shown with its own
 * Cancelled status badge everywhere a service's status is displayed.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('booking_services', 'cancelled_at')) {
            return;
        }

        Schema::table('booking_services', function (Blueprint $table) {
            $table->timestamp('cancelled_at')->nullable()->after('assignment_remark');
            $table->string('cancel_reason')->nullable()->after('cancelled_at');
        });
    }

    public function down(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            $table->dropColumn(['cancelled_at', 'cancel_reason']);
        });
    }
};
