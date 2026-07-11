<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTableTermsAndCondtionsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('terms_and_condtions', function (Blueprint $table) {
            $table->string('title')->default('')->after('id');
            $table->string('type')->default('')->after('title');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('terms_and_condtions', function (Blueprint $table) {
        $table->dropColumn(['title', 'type']);
        });
    }
}
