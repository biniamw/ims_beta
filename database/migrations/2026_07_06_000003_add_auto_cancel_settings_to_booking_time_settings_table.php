<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_time_settings', 'auto_cancel_daily_minutes')) {
                $table->unsignedSmallInteger('auto_cancel_daily_minutes')->nullable()->after('use_ethiopian_calendar');
            }
            if (!Schema::hasColumn('booking_time_settings', 'auto_cancel_past_days_enabled')) {
                $table->boolean('auto_cancel_past_days_enabled')->default(false)->after('auto_cancel_daily_minutes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (Schema::hasColumn('booking_time_settings', 'auto_cancel_past_days_enabled')) {
                $table->dropColumn('auto_cancel_past_days_enabled');
            }
            if (Schema::hasColumn('booking_time_settings', 'auto_cancel_daily_minutes')) {
                $table->dropColumn('auto_cancel_daily_minutes');
            }
        });
    }
};
