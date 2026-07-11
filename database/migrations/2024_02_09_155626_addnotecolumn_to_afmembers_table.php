<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddnotecolumnToAfmembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('afmembers', function (Blueprint $table) {
            $table->string('cluster')->nullable()->after('qrcode');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('afmembers', function (Blueprint $table) {
            $table->dropColumn('cluster');
        });
    }
}
