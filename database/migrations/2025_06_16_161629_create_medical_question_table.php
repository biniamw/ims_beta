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
    Schema::create('dn_medical_questions', function (Blueprint $table) {
      $table->id();
      $table->string('title')->nullable(); // YYYY-MM
      $table->string('description')->nullable(); // YYYY-MM
      $table->string('remark')->nullable(); // YYYY-MM
      $table->unsignedBigInteger('statuses_id')->nullable();
    //   $table
    //     ->foreignId('statuses_id')
    //     ->nullable()
    //     ->constrained();

      $table->unsignedBigInteger('users_id')->nullable();
    //   $table
    //     ->foreignId('users_id')
    //     ->nullable()
    //     ->constrained();
      $table->unsignedBigInteger('categories_id')->nullable();
      $table->unsignedBigInteger('services_id')->nullable();
      $table->unsignedBigInteger('service_type')->nullable();

      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('dn_medical_questions');
  }
};
