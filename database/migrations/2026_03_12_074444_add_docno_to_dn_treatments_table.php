<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDocnoToDnTreatmentsTable extends Migration
{
    public function up()
    {
        Schema::table('dn_treatments', function (Blueprint $blueprint) {
            // Adds the column 'docno' after 'id'
            $blueprint->string('docno')->nullable()->after('id');
        });
    }

    public function down()
    {
        Schema::table('dn_treatments', function (Blueprint $blueprint) {
            $blueprint->dropColumn('docno');
        });
    }
}
