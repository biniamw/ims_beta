<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Single-row settings table, matching the booking_time_settings convention
 * already used in this app. approval_method chooses how a store officer
 * confirms a material issue on the kiosk: 'pin' (default, existing flow)
 * or 'signature' (replaces the PIN pad with a touch signature pad).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('store_kiosk_settings')) {
            return;
        }

        Schema::create('store_kiosk_settings', function (Blueprint $table) {
            $table->id();
            $table->string('approval_method', 20)->default('pin');
            $table->timestamps();
        });

        DB::table('store_kiosk_settings')->insert([
            'approval_method' => 'pin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_kiosk_settings');
    }
};
