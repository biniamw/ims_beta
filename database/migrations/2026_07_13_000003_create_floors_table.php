<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (Schema::hasTable('floors')) {
      return;
    }

    Schema::create('floors', function (Blueprint $table) {
      $table->id();
      $table->string('name')->unique();
      $table->unsignedInteger('sort_order')->default(0);
      $table->string('status')->default('Active');
      $table->timestamps();
    });

    DB::table('floors')->insert([
      [
        'name' => 'Ground Floor',
        'sort_order' => 1,
        'status' => 'Active',
        'created_at' => now(),
        'updated_at' => now(),
      ],
      [
        'name' => '1st Floor',
        'sort_order' => 2,
        'status' => 'Active',
        'created_at' => now(),
        'updated_at' => now(),
      ],
      [
        'name' => '2nd Floor',
        'sort_order' => 3,
        'status' => 'Active',
        'created_at' => now(),
        'updated_at' => now(),
      ],
    ]);
  }

  public function down(): void
  {
    Schema::dropIfExists('floors');
  }
};
