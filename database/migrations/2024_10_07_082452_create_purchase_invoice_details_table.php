<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseInvoiceDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchaseinvoicedetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchaseinvoice_id')->constrained();
            $table->integer('grn')->nullable()->default(1);
            $table->integer('commodity')->nullable()->default(1);
            $table->string('grade')->nullable()->default('');
            $table->string('proccesstype')->nullable()->default('');
            $table->string('cropyear')->nullable()->default('');
            $table->integer('uom')->nullable()->default(1);
            $table->double('nofbag',15,2)->nullable()->default(0.00);
            $table->double('bagwieght',15,2)->nullable()->default(0.00);
            $table->double('netkg',15,2)->nullable()->default(0.00);
            $table->double('totalkg',15,2)->nullable()->default(0.00);
            $table->double('ton',15,2)->nullable()->default(0.00);
            $table->double('feresula',15,2)->nullable()->default(0.00);
            $table->double('price',15,2)->nullable()->default(0.00);
            $table->double('total',15,2)->nullable()->default(0.00);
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
        Schema::dropIfExists('purchaseinvoicedetails');
    }
}
