<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSerialandbatchnumTempsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('serialandbatchnum_temps', function (Blueprint $table) {
            $table->id();
            $table->integer('header_id')->nullable()->default(0);
            $table->integer('item_id')->nullable()->default(0);
            $table->integer('store_id')->nullable()->default(0);
            $table->integer('brand_id')->nullable()->default(0);
            $table->string('ModelName')->nullable();
            $table->date('ManufactureDate')->nullable();
            $table->date('ExpireDate')->nullable();
            $table->string('SerialNumber')->nullable();
            $table->string('BatchNumber')->nullable();
            $table->integer('IsIssued')->nullable()->default(0);
            $table->integer('IsSold')->nullable()->default(0);
            $table->integer('TransactionType')->nullable()->default(0);
            $table->date('TransactionDate')->nullable();
            $table->string('Common')->nullable();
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
        Schema::dropIfExists('serialandbatchnum_temps');
    }
}
