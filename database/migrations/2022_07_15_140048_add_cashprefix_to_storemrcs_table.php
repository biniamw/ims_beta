<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCashprefixToStoremrcsTable extends Migration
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
            $table->string('cashprefix')->nullable()->after('fiscalvoidtype');
            $table->string('creditprefix')->nullable()->after('cashprefix');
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
        $table->dropColumn(['cashprefix','creditprefix']);
        });
    }
}
