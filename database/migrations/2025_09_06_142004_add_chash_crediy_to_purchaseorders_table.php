<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChashCrediyToPurchaseordersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_payment_orders', function (Blueprint $table) {
            $table->decimal('cash_amount', 15, 2)->default(0)->after('payable_amount');
            $table->decimal('credit_amount', 15, 2)->default(0)->after('cash_amount');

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
            $table->dropColumn('cash_amount');
            $table->dropColumn('credit_amount');
        });
    }
}
