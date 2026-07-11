<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPayrolldocToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            //
            $table->string('PayrollAddPrefix')->nullable();
            $table->integer('PayrollAddNumber')->default(0)->nullable();
            $table->string('PayrollPrefix')->nullable();
            $table->integer('PayrollNumber')->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            //
            $table->dropColumn('PayrollAddPrefix');
            $table->dropColumn('PayrollAddNumber');
            $table->dropColumn('PayrollPrefix');
            $table->dropColumn('PayrollNumber');
        });
    }
}
