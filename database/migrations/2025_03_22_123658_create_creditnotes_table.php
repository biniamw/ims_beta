<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditnotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('creditnotes', function (Blueprint $table) {
            $table->id();
            $table->string('docno')->nullable()->default('');
            $table->integer('docnocount')->nullable()->default(0);
            $table->string('reference')->nullable()->default('');
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('store_id')->constrained();
            $table->string('preparedate')->nullable()->default('');
            $table->double('subtotal', 15, 2)->default(0.00)->nullable();
            $table->double('tax', 15, 2)->default(0.00)->nullable();
            $table->double('grandtotal', 15, 2)->default(0.00)->nullable();
            $table->double('withold', 15, 2)->default(0.00)->nullable();
            $table->double('vat', 15, 2)->default(0.00)->nullable();
            $table->double('netpay', 15, 2)->default(0.00)->nullable();
            $table->integer('istaxable')->default(0)->nullable();
            $table->integer('status')->default(0)->nullable();
            $table->integer('oldstatus')->default(0)->nullable();
            $table->text('memo')->nullable()->default('');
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
        Schema::dropIfExists('creditnotes');
    }
}
