<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasevaulationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchasevaulations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq')->constrained();
            $table->string('documentumber')->nullable();
            $table->string('date')->nullable();
            $table->string('type')->nullable();
            $table->string('petype')->nullable();
            $table->integer('status')->default(0);
            $table->integer('oldstatus')->default(-1);
            $table->string('voidby')->nullable();
            $table->string('undovoidby')->nullable();
            $table->string('verifiedby')->nullable();
            $table->string('approveby')->nullable();
            $table->string('fiscalyear')->default(0);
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
        Schema::dropIfExists('purchasevaulations');
    }
}
