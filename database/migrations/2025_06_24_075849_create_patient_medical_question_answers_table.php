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
    Schema::create('dn_patient_medical_question_answers', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('client_concents_id')->nullable();
    //   $table
    //     ->foreignId('client_concents_id')
    //     ->nullable()
    //     ->constrained();
      $table->string('text_answer')->nullable(); // YYYY-MM
      $table->unsignedBigInteger('concet_spa_questions_id')->nullable();
    //   $table
    //     ->foreignId('concet_spa_questions_id')
    //     ->nullable()
    //     ->constrained();
      $table->unsignedBigInteger('concet_spa_questions_options_id')->nullable();

    //   $table
    //     ->foreignId('concet_spa_questions_options_id')
    //     ->nullable()
    //     ->constrained();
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
    
      $table->string('descripiton')->nullable(); // YYYY-MM
      $table->string('remark')->nullable(); // YYYY-MM

      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('dn_patient_medical_question_answers');
  }
};
