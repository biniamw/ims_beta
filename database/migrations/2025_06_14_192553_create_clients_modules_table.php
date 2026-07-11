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
    Schema::create('clients_modules', function (Blueprint $table) {
      $table->id();
      $table
        ->foreignId('memberships_id')
        ->nullable()
        ->constrained();
      $table
        ->foreignId('modules_id')
        ->nullable()
        ->constrained();
      $table
        ->foreignId('statuses_id')
        ->nullable()
        ->constrained();

      $table
        ->foreignId('users_id')
        ->nullable()
        ->constrained();
      $table->string('remark')->nullable(); // YYYY-MM

      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('clients_modules');
  }
};
