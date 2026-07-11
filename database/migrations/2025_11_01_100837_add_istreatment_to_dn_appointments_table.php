<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIstreatmentToDnAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            $table->boolean('istreatment')->default(false)->after('temp_status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            $table->dropColumn('istreatment');
        });
    }
}
