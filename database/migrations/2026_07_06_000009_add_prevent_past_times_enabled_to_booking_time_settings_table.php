<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_time_settings', 'prevent_past_times_enabled')) {
                $table->boolean('prevent_past_times_enabled')->default(true)->after('category_drag_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (Schema::hasColumn('booking_time_settings', 'prevent_past_times_enabled')) {
                $table->dropColumn('prevent_past_times_enabled');
            }
        });
    }
};
