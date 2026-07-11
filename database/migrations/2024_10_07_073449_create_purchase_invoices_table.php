<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchaseinvoices', function (Blueprint $table) {
            $table->id();
            $table->string('docno')->nullable()->default('');
            $table->string('productype')->nullable()->default('');
            $table->integer('supplier')->nullable()->default(1);
            $table->string('reference')->nullable()->default('');
            $table->integer('poid')->nullable()->default(1);
            $table->string('commoditype')->nullable()->default('');
            $table->string('commoditysource')->nullable()->default('');
            $table->string('commoditystatus')->nullable()->default('');
            $table->string('name')->nullable()->default('');
            $table->string('path')->nullable()->default('');
            $table->string('invoicedate')->nullable()->default('');
            $table->string('invoicetype')->nullable()->default('');
            $table->string('paymentype')->nullable()->default('');
            $table->string('voucherno')->nullable()->default('');
            $table->string('invoiceno')->nullable()->default('');
            $table->string('mrc')->nullable()->default('');
            $table->string('fiscalyear')->nullable()->default('');
            $table->integer('status')->nullable()->default(0);
            $table->integer('oldstatus')->nullable()->default(0);
            $table->integer('istaxable')->nullable()->default(0);
            $table->double('subtotal',15,2)->nullable()->default(0.00);
            $table->double('tax',15,2)->nullable()->default(0.00);
            $table->double('grandtotal',15,2)->nullable()->default(0.00);
            $table->double('withold',15,2)->nullable()->default(0.00);
            $table->double('vat',15,2)->nullable()->default(0.00);
            $table->double('netpay',15,2)->nullable()->default(0.00);
            $table->string('memo')->nullable()->default('');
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
        Schema::dropIfExists('purchaseinvoices');
    }
}
