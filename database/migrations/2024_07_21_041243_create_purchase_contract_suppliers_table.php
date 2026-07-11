<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseContractSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pcontractsuppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchasecontract_id')->constrained();
            $table->string('preparedate');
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
        Schema::dropIfExists('purchase_contract_suppliers');
    }
}
