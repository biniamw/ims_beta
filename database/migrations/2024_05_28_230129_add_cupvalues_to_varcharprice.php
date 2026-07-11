<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCupvaluesToVarcharprice extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->string('bagamount')->nullable()->default('')->after('screensieve');
            $table->string('proposedprice')->nullable()->default('')->after('qualityapproval');
            $table->string('customerprice')->nullable()->default('')->after('proposedprice');
            $table->string('finalprice')->nullable()->default('')->after('customerprice');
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
                $table->dropColumn(['bagamount','proposedprice','customerprice','finalprice']);
        });
    }
}
