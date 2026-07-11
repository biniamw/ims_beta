<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaidamountToPurchaseinvoicedetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseinvoicedetails', function (Blueprint $table) {
            $table->double('paidamount')->default(0.00)->nullable()->after('status');
            $table->string('paymentreference')->default('')->nullable()->after('paidamount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseinvoicedetails', function (Blueprint $table) {
            $table->dropColumn(['paidamount','paymentreference']);
        });
    }
}
