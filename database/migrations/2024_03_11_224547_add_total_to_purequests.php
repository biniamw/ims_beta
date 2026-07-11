<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalToPurequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purequests', function (Blueprint $table) {
            $table->double('totalprice', 15, 2)->default(0.00)->after('memo');
            $table->double('withold', 15, 2)->default(0.00)->after('totalprice');
            $table->double('net', 15, 2)->default(0.00)->after('withold');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purequests', function (Blueprint $table) {
            $table->dropColumn(['totalprice','withold','contingency','net']);
        });
    }
}
