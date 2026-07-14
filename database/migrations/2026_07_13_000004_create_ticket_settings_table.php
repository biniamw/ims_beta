<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (Schema::hasTable('ticket_settings')) {
      return;
    }

    Schema::create('ticket_settings', function (Blueprint $table) {
      $table->id();
      $table->string('spa_prefix', 10)->default('SP');
      $table->string('salon_prefix', 10)->default('SL');
      $table->timestamps();
    });

    DB::table('ticket_settings')->insert([
      'spa_prefix' => 'SP',
      'salon_prefix' => 'SL',
      'created_at' => now(),
      'updated_at' => now(),
    ]);
  }

  public function down(): void
  {
    Schema::dropIfExists('ticket_settings');
  }
};
