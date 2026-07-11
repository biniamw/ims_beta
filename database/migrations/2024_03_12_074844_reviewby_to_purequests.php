<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReviewbyToPurequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purequests', function (Blueprint $table) {
            $table->text('reviewby')->nullable()->after('approveby');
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
            $table->dropColumn('reviewby');
        });
    }
}
