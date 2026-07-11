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
    Schema::create('dn_medical_question_options', function (Blueprint $table) {
      $table->id();
      $table->string('name')->nullable(); // YYYY-MM
      $table->unsignedBigInteger('concet_spa_questions_id')->nullable();
    //   $table
    //     ->foreignId('concet_spa_questions_id')
    //     ->nullable()
    //     ->constrained();

      $table->string('required')->nullable(); // YYYY-MM
      $table->string('type')->nullable(); // YYYY-MM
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
    
      $table->string('remark')->nullable(); // YYYY-MM
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('dn_medical_question_options');
  }
};
