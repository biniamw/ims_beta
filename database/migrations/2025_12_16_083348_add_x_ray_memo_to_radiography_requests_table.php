<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddXRayMemoToRadiographyRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
            Schema::table('radiography_requests', function (Blueprint $table) {
            $table->text('x_ray_memo')->nullable()->after('x_ray_images');
            });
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
            Schema::table('radiography_requests', function (Blueprint $table) {
                $table->dropColumn('x_ray_memo');
            });
        });
    }
}
