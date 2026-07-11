<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseordersdetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchaseordersdetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchaseorder_id')->constrained();
            $table->integer('itemid')->default(1);
            $table->string('cropyear')->nullable();
            $table->string('proccesstype')->nullable();
            $table->string('uom')->nullable();
            $table->integer('qty')->default(0)->nullable();
            $table->double('totalkg', 8, 2)->default(0.00);
            $table->double('feresula', 8, 2)->default(0.00);
            $table->double('price', 8, 2)->default(0.00);
            $table->string('status')->nullable();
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
        Schema::dropIfExists('purchaseordersdetails');
    }
}

