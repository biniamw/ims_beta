<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUomamountToPurdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purdetails', function (Blueprint $table) {
            $table->double('uomamount',15,2)->after('qty')->nullable()->default(0.00);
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
            $table->dropColumn('uomamount');
        });
    }
}
