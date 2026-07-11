<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNamepathToCreditnotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('creditnotes', function (Blueprint $table) {
            $table->after('oldstatus', function (Blueprint $table) {
                $table->string('name')->nullable()->default('');
                $table->string('path')->nullable()->default('');
                $table->string('pricevalidity')->nullable()->default('');
                $table->string('expiredate')->nullable()->default('');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('creditnotes', function (Blueprint $table) {
            $table->dropColumn(['name', 'path', 'pricevalidity', 'expiredate']);
        });
    }
}
