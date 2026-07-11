<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierlogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplierlogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesupllier_id')->constrained();
            $table->string('docno')->nullable()->default('');
            $table->double('istaxable',15,2)->nullable()->default(0.00);
            $table->double('subtotal',15,2)->nullable()->default(0.00);
            $table->double('tax',15,2)->nullable()->default(0.00);
            $table->double('grandtotal',15,2)->nullable()->default(0.00);
            $table->double('withold',15,2)->nullable()->default(0.00);
            $table->double('netpay',15,2)->nullable()->default(0.00);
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
        Schema::dropIfExists('supplierlogs');
    }
}
