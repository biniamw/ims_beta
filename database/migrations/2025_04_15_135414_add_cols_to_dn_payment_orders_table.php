<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColsToDnPaymentOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_payment_orders', function (Blueprint $table) {
            $table->date('invoice_date')->nullable();
            $table->string('invoice_remark')->nullable();
            $table->double('vat')->nullable();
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
            $table->dropColumn('invoice_date');
            $table->dropColumn('invoice_remark');
            $table->dropColumn('vat');
        });
    }
}
