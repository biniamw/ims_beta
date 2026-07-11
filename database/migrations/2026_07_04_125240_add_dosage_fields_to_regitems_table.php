<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDosageFieldsToRegitemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('regitems', function (Blueprint $table) {
            $table->string('dosage_form')->nullable()->default(null)->after('standard_factor');
            $table->string('route')->nullable()->default(null)->after('dosage_form');
            $table->string('frequency')->nullable()->default(null)->after('route');
            $table->string('duration')->nullable()->default(null)->after('frequency');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('regitems', function (Blueprint $table) {
            $table->dropColumn(['dosage_form', 'route', 'frequency', 'duration']);
        });
    }
}
