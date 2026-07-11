<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purdetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purequest_id')->constrained();
            $table->foreignId('regitem_id')->default(1)->constrained();
            $table->foreignId('commudities_id')->default(1)->constrained();
            $table->integer('qty')->default(0);
            $table->double('price',15,2)->default(0);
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
        Schema::dropIfExists('purdetails');
    }
}
