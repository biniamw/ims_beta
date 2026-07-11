<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDateToPesupliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pesuplliers', function (Blueprint $table) {
            $table->integer('store')->after('docno')->nullable()->default(0);
            $table->string('orderdate')->after('store')->nullable()->default('');
            $table->string('deliverydate')->after('orderdate')->nullable()->default('');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pesuplliers', function (Blueprint $table) {
            $table->dropColumn(['store','orderdate','deliverydate']);
        });
    }
}
