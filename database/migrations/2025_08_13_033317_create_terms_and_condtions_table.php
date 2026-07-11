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
    Schema::create('terms_and_condtions', function (Blueprint $table) {
      $table->id();
      $table->string('name')->nullable(); // YYYY-MM
      $table->string('remark')->nullable(); // YYYY-MM

    //   $table
    //     ->foreignId('categories_id')
    //     ->nullable()
    //     ->constrained();
    //   $table
    //     ->foreignId('services_id')
    //     ->nullable()
    //     ->constrained();
    //   $table
    //     ->foreignId('statuses_id')
    //     ->nullable()
    //     ->constrained();
    //   $table
    //     ->foreignId('users_id')
    //     ->nullable()
    //     ->constrained();

      $table->unsignedBigInteger('categories_id')->nullable();
      $table->unsignedBigInteger('services_id')->nullable();
      $table->unsignedBigInteger('statuses_id')->nullable();
      $table->unsignedBigInteger('users_id')->nullable();


      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('terms_and_condtions');
  }
};
