<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAppointmentFieldsToDnAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_appointments', function (Blueprint $table) {
            // Text columns
            $table->text('appointment_given_for')->nullable()->after('remark');
            $table->text('dental_chart')->nullable()->after('appointment_given_for');

            // Boolean column
            $table->boolean('is_end')->default(false)->after('dental_chart');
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
            $table->dropColumn(['appointment_given_for', 'dental_chart', 'is_end']);
        });
    }
}
