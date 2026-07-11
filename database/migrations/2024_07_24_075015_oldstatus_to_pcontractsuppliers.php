<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OldstatusToPcontractsuppliers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pcontractsuppliers', function (Blueprint $table) {
                $table->integer('oldstatus')->after('status')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pcontractsuppliers', function (Blueprint $table) {
            $table->dropColumn('oldstatus');
        });
    }
}
