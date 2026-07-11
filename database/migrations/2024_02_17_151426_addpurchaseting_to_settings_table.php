<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddpurchasetingToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('purchaseprefix')->nullable()->after('proformaothernote');
            $table->integer('purchaseno')->default(0)->after('purchaseprefix');
            $table->double('budget')->default(0)->after('purchaseno');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['purchaseprefix','purchaseno','budget']);
        });
    }
}
