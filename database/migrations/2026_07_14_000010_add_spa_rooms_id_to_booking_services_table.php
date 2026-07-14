<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_services', 'spa_rooms_id')) {
                $table->unsignedBigInteger('spa_rooms_id')->nullable()->after('floor');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (Schema::hasColumn('booking_services', 'spa_rooms_id')) {
                $table->dropColumn('spa_rooms_id');
            }
        });
    }
};
