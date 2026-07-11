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
    Schema::create('dn_patient_medical_questions', function (Blueprint $table) {
      $table->id();

      $table->string('concent_id')->nullable(); // YYYY-MM
      $table->unsignedBigInteger('memberships_id')->nullable();
    //   $table
    //     ->foreignId('memberships_id')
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

      $table->string('remark')->nullable(); // YYYY-MM

      $table->unsignedTinyInteger('status')->nullable();
      $table->unsignedTinyInteger('temp_status')->nullable();
      $table->unsignedTinyInteger('mode')->nullable();
      $table->unsignedTinyInteger('service_type')->nullable();
      $table->date('expires_on')->nullable();
      $table->unsignedBigInteger('appointment_id')->nullable();
      $table->unsignedBigInteger('concet_tablets_id')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('dn_patient_medical_questions');
  }
};
