<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_time_settings', 'show_time_period_label')) {
                $table->boolean('show_time_period_label')->default(true)->after('show_ethiopian_time');
            }
        });

        // Single time format is now the out-of-the-box default; the combined
        // display is opt-in via the Booking Time setting.
        DB::table('booking_time_settings')->update(['show_ethiopian_time' => false]);
    }

    public function down(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (Schema::hasColumn('booking_time_settings', 'show_time_period_label')) {
                $table->dropColumn('show_time_period_label');
            }
        });
    }
};
