<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchasecontracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchasecontract_id')->constrained();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('ecxno');
            $table->string('ddano');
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
        Schema::dropIfExists('purchasecontracts');
    }
}
