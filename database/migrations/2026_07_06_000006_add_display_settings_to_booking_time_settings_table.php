<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_time_settings', 'full_time_enabled')) {
                $table->boolean('full_time_enabled')->default(true)->after('auto_cancel_past_days_enabled');
            }
            if (!Schema::hasColumn('booking_time_settings', 'time_format')) {
                $table->string('time_format', 3)->default('12h')->after('full_time_enabled');
            }
            if (!Schema::hasColumn('booking_time_settings', 'show_ethiopian_time')) {
                $table->boolean('show_ethiopian_time')->default(true)->after('time_format');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (Schema::hasColumn('booking_time_settings', 'show_ethiopian_time')) {
                $table->dropColumn('show_ethiopian_time');
            }
            if (Schema::hasColumn('booking_time_settings', 'time_format')) {
                $table->dropColumn('time_format');
            }
            if (Schema::hasColumn('booking_time_settings', 'full_time_enabled')) {
                $table->dropColumn('full_time_enabled');
            }
        });
    }
};
