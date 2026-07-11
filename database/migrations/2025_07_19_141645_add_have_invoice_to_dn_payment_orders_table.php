<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHaveInvoiceToDnPaymentOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_payment_orders', function (Blueprint $table) {
            $table->boolean('have_invoice')->default(false)->after('invoice_to')->comment('Indicates if the payment order has an associated invoice');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_payment_orders', function (Blueprint $table) {
            $table->dropColumn('have_invoice');
        });
    }
}
