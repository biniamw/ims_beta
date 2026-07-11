<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommoditystatusToPurchaseorders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseorders', function (Blueprint $table) {
            $table->string('commudtytype')->after('store')->nullable()->default('');
            $table->string('commudtysource')->after('commudtytype')->nullable()->default('');
            $table->string('commudtystatus')->after('commudtysource')->nullable()->default('');
            $table->string('prirority')->after('commudtystatus')->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseorders', function (Blueprint $table) {
            $table->dropColumn(['commudtytype','commudtysource','commudtystatus','prirority']);
        });
    }
}
