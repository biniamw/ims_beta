<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddnotecolumnToPurequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purequests', function (Blueprint $table) {
            $table->string('voidby')->nullable()->after('status');
            $table->text('reason')->nullable()->after('voidby');
            $table->string('undovoidby')->nullable()->after('reason');
            $table->string('verifyby')->nullable()->after('undovoidby');
            $table->string('aouthorizeby')->nullable()->after('verifyby');
            $table->string('approveby')->nullable()->after('aouthorizeby');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purequests', function (Blueprint $table) {
            $table->dropColumn(['voidby','reason','undovoidby','verifyby','aouthorizeby','approveby']);
        });
    }
}