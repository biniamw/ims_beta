<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWitholdToPurchasevaulations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasevaulations', function (Blueprint $table) {
            $table->double('withold')->nullable(0.00)->after('totalprice');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchasevaulations', function (Blueprint $table) {
            $table->dropColumn('withold');
        });
    }
}
