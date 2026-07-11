<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePcdetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pcdetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchasecontract_id')->constrained()->default(1);
            $table->foreignId('pcontractsupplier_id')->constrained()->default(1);
            $table->integer('itemid')->nullable()->default(0);
            $table->string('proccesstype')->nullable()->default('');
            $table->string('grade')->nullable()->default('');
            $table->double('ton',15,2)->nullable()->default(0.00);
            $table->double('kg',15,2)->nullable()->default(0.00);
            $table->double('feresula',15,2)->nullable()->default(0.00);
            $table->double('percentage')->nullable()->default(0.00);
            $table->string('signedate')->nullable()->default('');
            $table->string('endate')->nullable()->default('');
            $table->string('ectalocation')->nullable()->default('');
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
        Schema::dropIfExists('pcdetails');
    }
}
