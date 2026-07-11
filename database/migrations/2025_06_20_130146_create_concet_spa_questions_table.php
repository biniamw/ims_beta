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
    Schema::create('concet_spa_questions', function (Blueprint $table) {
      $table->id();
      $table->string('question')->nullable(); // YYYY-MM
      $table->string('required')->nullable(); // YYYY-MM
      $table
        ->foreignId('concet_spas_id')
        ->nullable()
        ->constrained();
      $table->string('type')->nullable(); // YYYY-MM
      $table
        ->foreignId('statuses_id')
        ->nullable()
        ->constrained();
      $table
        ->foreignId('users_id')
        ->nullable()
        ->constrained();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('concet_spa_questions');
  }
};
