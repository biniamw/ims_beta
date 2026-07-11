<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasevaulationdetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchasevaulationdetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchasevaulation_id')->constrained();
            $table->foreignId('regitem_id')->default(1)->constrained();
            $table->foreignId('commudities_id')->default(1)->constrained();
            $table->foreignId('woreda_id')->default(1)->constrained();
            $table->string('commudtytype')->nullable();
            $table->string('source')->nullable();
            $table->double('feresula', 15, 2)->default(0.00);
            $table->string('certificate')->nullable();
            $table->string('status')->nullable();
            $table->string('grade')->nullable();
            $table->string('proccesstype')->nullable();
            $table->string('oum')->nullable();
            $table->string('netwieght')->nullable();
            $table->string('packageunit')->nullable();
            $table->string('nofpackages')->nullable();
            $table->string('packagingcontent')->nullable();
            $table->string('grosswieght')->nullable();
            $table->integer('qty')->default(0);
            $table->double('price',15,2)->default(0.00);
            $table->double('totalprice',15,2)->default(0.00);
            $table->string('remark')->nullable();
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
        Schema::dropIfExists('purchasevaulationdetails');
    }
}
