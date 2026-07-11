<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSerialnumberhistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('serialnumberhistories', function (Blueprint $table) {
            $table->id();
            $table->integer('serialnumheader_id')->default(0);
            $table->integer('transactionheader_id')->default(0);
            $table->string('DocumentNumber')->nullable();
            $table->integer('TransactionType')->nullable()->default(0);
            $table->date('TransactionDate')->nullable();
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
        Schema::dropIfExists('serialnumberhistories');
    }
}
