<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommuditytypeToPurdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(){
        Schema::table('purdetails', function (Blueprint $table) {
            $table->string('commudtytype')->nullable()->after('commudities_id');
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
            $table->dropColumn('commudtytype');
        });
    }
}
