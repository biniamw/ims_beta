<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MinilogcolumnToProformasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('proformas', function (Blueprint $table) {
            $table->string('winby')->nullable()->after('RfQNumber');
            $table->string('failby')->nullable()->after('winby');
            $table->string('extendby')->nullable()->after('failby');
            $table->string('lasteditedby')->nullable()->after('extendby');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('proformas', function (Blueprint $table) {
            $table->dropColumn(['winby','failby','extendby','lasteditedby']);
        });
    }
}
