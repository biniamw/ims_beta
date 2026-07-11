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
    Schema::create('concet_spas', function (Blueprint $table) {
      $table->id();
      $table->unsignedTinyInteger('language')->default(1);
      $table->string('title')->nullable(); // YYYY-MM
      $table->string('service_type')->nullable();
      $table->string('description')->nullable(); // YYYY-MM
      $table->string('remark')->nullable(); // YYYY-MM
      $table
        ->foreignId('categories_id')
        ->nullable()
        ->constrained();
      $table
        ->foreignId('services_id')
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
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('concet_spas');
  }
};
