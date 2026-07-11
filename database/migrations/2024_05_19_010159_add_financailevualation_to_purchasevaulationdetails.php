<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFinancailevualationToPurchasevaulationdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->integer('bagamount')->nullable()->default(0)->after('screensieve');
            $table->string('qualitygrade')->nullable()->default('')->after('bagamount');
            $table->string('qualityapproval')->nullable()->default('')->after('qualitygrade');
            $table->double('proposedprice',15,2)->nullable()->default(0.00)->after('qualityapproval');
            $table->double('finalprice',15,2)->nullable()->default(0.00)->after('proposedprice');
            $table->integer('isevaualated')->nullable()->default(0)->after('woreda_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->dropColumn(['bagamount','qualitygrade','qualityapproval','proposeprice','finalprice','isevaualated']);
        });
    }
}
