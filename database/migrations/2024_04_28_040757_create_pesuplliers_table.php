<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePesuplliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pesuplliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchasevaulation_id')->constrained();
            $table->foreignId('customers_id')->constrained();
            $table->string('phone')->nullable();
            $table->string('recievedate')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pesuplliers');
    }
}
