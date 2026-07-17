<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (!Schema::hasTable('ticket_settings') || Schema::hasColumn('ticket_settings', 'digit_length')) {
      return;
    }

    Schema::table('ticket_settings', function (Blueprint $table) {
      $table->unsignedTinyInteger('digit_length')->default(4)->after('salon_prefix');
    });
  }

  public function down(): void
  {
    if (!Schema::hasTable('ticket_settings') || !Schema::hasColumn('ticket_settings', 'digit_length')) {
      return;
    }

    Schema::table('ticket_settings', function (Blueprint $table) {
      $table->dropColumn('digit_length');
    });
  }
};
