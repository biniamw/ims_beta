<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditNoteDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('credit_note_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creditnote_id')->constrained();
            $table->foreignId('regitem_id')->constrained();
            $table->foreignId('uom_id')->constrained();
            $table->integer('quantity')->default(0)->nullable(); // Quantity of the product
            $table->decimal('unit_price', 15, 2)->default(0.00)->nullable(); // Price per unit of the product
            $table->decimal('total_price', 15, 2)->default(0.00)->nullable();
            $table->decimal('retail_price', 15, 2)->default(0.00)->nullable();
            $table->decimal('wholesale_price', 15, 2)->default(0.00)->nullable();
            $table->integer('miqty')->default(0)->nullable();
            $table->string('dprice')->default('')->nullable();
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
        Schema::dropIfExists('credit_note_details');
    }
}
