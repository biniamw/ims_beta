<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDoctorIdToRadiographyRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('radiography_requests', function (Blueprint $table) {
                $table->unsignedBigInteger('doctor_id')
                ->nullable() // Assuming a request might not always be linked to a general doctor immediately
                ->after('radiologist_id');

            // 2. Define the foreign key constraint
            $table->foreign('doctor_id')
                ->references('id')
                ->on('employes') // Correct table name for the foreign key reference
                ->onDelete('set null');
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
            $table->dropForeign(['doctor_id']);
            // 2. Then, drop the column
            $table->dropColumn('doctor_id');
        });
    }
}
