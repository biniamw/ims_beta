<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTechnicalevualationToPurchasevaulationdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->integer('evrequesteditemid')->default(1)->after('requesteditemid');
            $table->string('evcropyear')->nullable()->default('')->after('cropyear');
            $table->string('evproccesstype')->nullable()->default('')->after('proccesstype');
            $table->string('evmoisture')->nullable()->default('')->after('evproccesstype');
            $table->double('evcupvalue',15,2)->default(0.00)->after('evmoisture');
            $table->string('evscore')->nullable()->default('')->after('evcupvalue');
            $table->string('evstatus')->nullable()->default('')->after('evscore');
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
            $table->dropColumn(['evrequesteditemid','evcropyear','evproccesstype','evmoisture','evcupvalue','evscore','evstatus']);
        });
    }
}
