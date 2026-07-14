<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_time_settings', 'category_drag_enabled')) {
                $table->boolean('category_drag_enabled')->default(true)->after('show_time_period_label');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (Schema::hasColumn('booking_time_settings', 'category_drag_enabled')) {
                $table->dropColumn('category_drag_enabled');
            }
        });
    }
};
