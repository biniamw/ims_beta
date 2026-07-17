<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('booking_time_settings', 'time_format')) {
            DB::statement('ALTER TABLE booking_time_settings MODIFY time_format VARCHAR(20) NOT NULL DEFAULT \'12h\'');
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('booking_time_settings', 'time_format')) {
            DB::statement('ALTER TABLE booking_time_settings MODIFY time_format VARCHAR(3) NOT NULL DEFAULT \'12h\'');
        }
    }
};
