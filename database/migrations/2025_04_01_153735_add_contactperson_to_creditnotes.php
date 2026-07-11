<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContactpersonToCreditnotes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('creditnotes', function (Blueprint $table) {
            $table->after('oldstatus', function (Blueprint $table) {
                $table->string('contactperson')->nullable()->default('');
                $table->string('address')->nullable()->default('');
                $table->string('phone')->nullable()->default('');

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
        Schema::table('creditnotes', function (Blueprint $table) {
            $table->dropColumn(['contactperson', 'address', 'phone']);
        });
    }
}
