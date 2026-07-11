<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescriptionToPeinitiations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('peinitiations', function (Blueprint $table) {
            $table->text('remark')->nullable()->after('cropyear');
            $table->text('description')->nullable()->after('remark');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('peinitiations', function (Blueprint $table) {
            $table->dropColumn(['remark','description',]);
        });
    }
}
