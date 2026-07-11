<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWoredaToPurdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purdetails', function (Blueprint $table) {
            $table->foreignId('woreda_id')->after('commudities_id')->default(1)->constrained();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purdetails', function (Blueprint $table) {
            $table->dropColumn('woreda_id');
        });
    }
}
