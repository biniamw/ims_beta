<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFindingsToRadiographyRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            $table->text('findings')->nullable()->after('x_ray_memo');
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
            $table->dropColumn('findings');
        });
    }
}
