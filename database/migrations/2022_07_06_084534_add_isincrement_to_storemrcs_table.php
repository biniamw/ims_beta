<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsincrementToStoremrcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('storemrcs', function (Blueprint $table) {
            //
            $table->integer('isincrement')->default(0)->after('fiscalvoidtype');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('storemrcs', function (Blueprint $table) {
            //
            $table->dropColumn('isincrement');
        });
    }
}
