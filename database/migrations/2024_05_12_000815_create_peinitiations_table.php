<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePeinitiationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peinitiations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchasevaulation_id')->constrained();
            $table->foreignId('regitem_id')->default(1)->constrained();
            $table->foreignId('commudities_id')->default(1)->constrained();
            $table->foreignId('woreda_id')->default(1)->constrained();
            $table->string('sampleamount')->nullable();
            $table->integer('qty')->default(0);
            $table->string('proccesstype')->nullable();
            $table->string('cropyear')->nullable();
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
        Schema::dropIfExists('peinitiations');
    }
}
