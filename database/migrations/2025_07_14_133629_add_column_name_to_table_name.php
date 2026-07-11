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
    Schema::table('memberships', function (Blueprint $table) {
     $table->string('name_title')->nullable();
      // $table
      //   ->unsignedTinyInteger('age')
      //   ->default(0)
      //   ->after('dob'); // YYYY-MM
      // $table->string('first_name')->nullable(); // YYYY-MM
      // $table->string('middle_name')->nullable(); // YYYY-MM
      // $table->string('last_name')->nullable(); // YYYY-MM
      // $table->integer('duration')->nullable(); // YYYY-MM
      // $table->integer('tolerance')->nullable(); // YYYY-MM
      // $table->integer('price')->nullable(); // YYYY-MM
      // $table->string('remark')->nullable(); // YYYY-MM
      // $table
      //   ->foreignId('statuses_id')
      //   ->nullable()
      //   ->constrained();
      // $table->integer('agree')->default(0); // YYYY-MM
      // $table
      //   ->foreignId('concet_client_lists_id')
      //   ->nullable()
      //   ->constrained();
      // $table
      //   ->foreignId('categories_id')
      //   ->nullable()
      //   ->constrained();
      // $table
      //   ->foreignId('services_id')
      //   ->nullable()
      //   ->constrained();
      // $table->string('name')->nullable(); // YYYY-MM
      // $table->string('service_type')->nullable(); // YYYY-MM

      // $table->string('browser')->nullable(); // YYYY-MM
      // $table
      //   ->foreignId('concet_tablets_id')
      //   ->nullable()
      //   ->constrained();

      // $table->string('service_type')->nullable(); // YYYY-MM
      // $table->string('remark')->nullable(); // YYYY-MM

      // $table->integer('pageid')->default(0);
      // $table->string('pagename', 191)->nullable();
      // $table->string('action', 191)->nullable();
      // $table->string('status', 191)->nullable();
      // $table->string('time', 191)->nullable();
      // $table->text('reason')->nullable();
      // $table->timestamps(); // created_at and updated_at
    });
  }

  /**
   * Reverse the migrations.
   */
  // public function down(): void
  // {
  //   Schema::table('memberships', function (Blueprint $table) {
  //     //
  //   });
  // }
};
