<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_time_settings', 'confirmation_method_required')) {
                $table->boolean('confirmation_method_required')->default(true)->after('prevent_past_times_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_time_settings', function (Blueprint $table) {
            if (Schema::hasColumn('booking_time_settings', 'confirmation_method_required')) {
                $table->dropColumn('confirmation_method_required');
            }
        });
    }
};
