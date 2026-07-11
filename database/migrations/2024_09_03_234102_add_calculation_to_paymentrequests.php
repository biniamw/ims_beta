<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCalculationToPaymentrequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paymentrequests', function (Blueprint $table) {
            $table->double('subtotal',15,2)->after('remainamount')->nullable()->default(0.00);
            $table->double('tax',15,2)->after('subtotal')->nullable()->default(0.00);
            $table->double('withold',15,2)->after('tax')->nullable()->default(0.00);
            $table->double('grandtotal',15,2)->after('withold')->nullable()->default(0.00);
            $table->double('netpay',15,2)->after('grandtotal')->nullable()->default(0.00);
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('paymentrequests', function (Blueprint $table) {
            $table->dropColumn(['subtotal','tax','withold','grandtotal','netpay']);
        });
    }
}
