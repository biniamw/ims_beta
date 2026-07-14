<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'planned_client_count_spa')) {
                $table->unsignedSmallInteger('planned_client_count_spa')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'planned_client_count_salon')) {
                $table->unsignedSmallInteger('planned_client_count_salon')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'planned_client_count_salon')) {
                $table->dropColumn('planned_client_count_salon');
            }
            if (Schema::hasColumn('bookings', 'planned_client_count_spa')) {
                $table->dropColumn('planned_client_count_spa');
            }
        });
    }
};
