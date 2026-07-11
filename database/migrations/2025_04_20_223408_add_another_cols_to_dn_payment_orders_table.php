<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAnotherColsToDnPaymentOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_payment_orders', function (Blueprint $table) {
            $table->date('waiting_date')->nullable();
            $table->double('total_discount')->nullable();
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
            $table->dropColumn('waiting_date');
            $table->dropColumn('total_discount');
        });
    }
}
