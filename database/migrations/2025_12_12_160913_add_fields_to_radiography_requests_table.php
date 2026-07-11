<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToRadiographyRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            $table->integer('status')->default(0)->after('priority');
            $table->integer('tempstatus')->nullable()->after('status');
            $table->text('radiography_finding')->nullable()->after('tempstatus');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('tempstatus');
            $table->dropColumn('radiography_finding');
        });
    }
}
