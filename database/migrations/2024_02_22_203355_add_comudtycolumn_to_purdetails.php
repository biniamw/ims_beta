<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddComudtycolumnToPurdetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purdetails', function (Blueprint $table) {
            $table->string('source')->nullable()->after('commudities_id');
            $table->double('feresula', 15, 2)->default(0.00)->after('qty');
            $table->string('certificate')->nullable()->after('source');
            $table->string('status')->nullable()->after('certificate');
            $table->string('grade')->nullable()->after('status');
            $table->string('proccesstype')->nullable()->after('grade');
            $table->string('oum')->nullable()->after('proccesstype');
            $table->string('netwieght')->nullable()->after('oum');
            $table->string('packageunit')->nullable()->after('netwieght');
            $table->string('nofpackages')->nullable()->after('packageunit');
            $table->string('packagingcontent')->nullable()->after('nofpackages');
            $table->string('grosswieght')->nullable()->after('packagingcontent');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purdetails', function (Blueprint $table) {
                $table->dropColumn(['source','feresula','certificate','status','grade','proccesstype','oum','netwieght','packageunit','nofpackages','nofpackages','packagingcontent','grosswieght']);
        });
    }
}
