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
    Schema::create('dn_medical_question_tablets', function (Blueprint $table) {
      $table->id();
      $table->string('name')->nullable(); // YYYY-MM
      $table->unsignedBigInteger('device_id')->nullable();
      $table->unsignedBigInteger('browser')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('dn_medical_question_tablets');
  }
};
