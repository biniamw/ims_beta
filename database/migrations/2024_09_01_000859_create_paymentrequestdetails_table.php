<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentrequestdetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('paymentrequestdetails', function (Blueprint $table) {
            $table->id();
            $table->integer('paymentrequestid')->nullable()->default(1);
            $table->string('grn')->nullable()->default('');
            $table->integer('commodity')->nullable()->default(1);
            $table->string('grade')->nullable()->default('');
            $table->string('proccesstype')->nullable()->default('');
            $table->string('cropyear')->nullable()->default('');
            $table->integer('nofbag')->nullable()->default(0);
            $table->double('totalkg',15,2)->nullable()->default(0.00);
            $table->double('feresula',15,2)->nullable()->default(0.00);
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
        Schema::dropIfExists('paymentrequestdetails');
    }
}
