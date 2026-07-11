<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFsnumberToStoremrcsTable extends Migration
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
            $table->string('fsnumber')->nullable()->after('status');
            $table->string('manualnumber')->nullable()->after('fsnumber');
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
            $table->dropColumn(['fsnumber','manualnumber']);
        });
    }
}
