<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('concet_tablets', function (Blueprint $table) {
      $table->id();
      $table->string('name')->nullable(); // YYYY-MM
      $table->string('browser')->nullable(); // YYYY-MM
      $table->string('remark')->nullable(); // YYYY-MM
      $table->string('device_id')->nullable(); // YYYY-MM
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('concet_tablets');
  }
};
