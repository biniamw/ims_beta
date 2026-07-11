<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaidamountToPaymentrequestdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paymentrequestdetails', function (Blueprint $table) {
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
        Schema::table('paymentrequestdetails', function (Blueprint $table) {
            $table->dropColumn(['paidamount','paymentreference']);
        });
    }
}
