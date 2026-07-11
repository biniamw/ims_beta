<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsConfirmedToSerialandbatchnumsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('serialandbatchnums', function (Blueprint $table) {
            //
            $table->integer('IsConfirmed')->nullable()->default(0)->after('TransactionType');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('serialandbatchnums', function (Blueprint $table) {
            //
            $table->dropColumn('IsConfirmed');
        });
    }
}
