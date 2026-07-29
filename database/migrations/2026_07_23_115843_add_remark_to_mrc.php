<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRemarkToMrc extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mrcs', function (Blueprint $table) {
            //
            $table->string('remark')->nullable()->default("")->after('MRCNumber');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mrcs', function (Blueprint $table) {
            //
            $table->dropColumn("remark");
        });
    }
}
