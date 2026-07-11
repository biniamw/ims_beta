<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyLogoToCompanyinfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companyinfos', function (Blueprint $table) {
            //
            $table->string('companyLogo')->nullable()->after('Logo');
            $table->string('logoPath')->nullable()->after('companyLogo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companyinfos', function (Blueprint $table) {
            //
            $table->dropColumn(['companyLogo','logoPath']);
        });
    }
}
