<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNamepathToPaymentrequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paymentrequests', function (Blueprint $table) {
            $table->string('name')->after('oldstatus')->nullable()->default('');
            $table->string('path')->after('name')->nullable()->default('');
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
            $table->dropColumn(['name','path']);
        });
    }
}
