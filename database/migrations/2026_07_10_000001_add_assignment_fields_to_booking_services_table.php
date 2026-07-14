<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_services', 'ticket_no')) {
                $table->string('ticket_no')->nullable()->after('therapists_id');
            }
            if (!Schema::hasColumn('booking_services', 'service_start_time')) {
                $table->dateTime('service_start_time')->nullable()->after('ticket_no');
            }
            if (!Schema::hasColumn('booking_services', 'service_finish_time')) {
                $table->dateTime('service_finish_time')->nullable()->after('service_start_time');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (Schema::hasColumn('booking_services', 'service_finish_time')) {
                $table->dropColumn('service_finish_time');
            }
            if (Schema::hasColumn('booking_services', 'service_start_time')) {
                $table->dropColumn('service_start_time');
            }
            if (Schema::hasColumn('booking_services', 'ticket_no')) {
                $table->dropColumn('ticket_no');
            }
        });
    }
};
