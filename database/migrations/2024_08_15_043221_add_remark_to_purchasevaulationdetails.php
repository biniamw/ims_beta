<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRemarkToPurchasevaulationdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->text('tecremark')->after('remark')->nullable()->default('');
            $table->text('fevremark')->after('tecremark')->nullable()->default('');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchasevaulationdetails', function (Blueprint $table) {
            $table->dropColumn(['tecremark','fevremark']);
        });
    }
}
