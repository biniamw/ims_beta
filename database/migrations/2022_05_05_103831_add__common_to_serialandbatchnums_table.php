<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommonToSerialandbatchnumsTable extends Migration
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
            $table->string('Common')->nullable()->after('TransactionDate');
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
            $table->dropColumn('Common');
        });
    }
}
