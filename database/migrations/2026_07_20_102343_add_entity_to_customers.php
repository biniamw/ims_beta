<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEntityToCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            //
            $table->string('entity')->nullable()->default("")->after('Code');
            $table->boolean('is_foreigner')->nullable()->default(false)->after('CustomerCategory');
            $table->bigInteger('sector')->nullable()->default(0)->after('is_foreigner');
            $table->bigInteger('city')->nullable()->default(0)->after('Country');
            $table->bigInteger('subcity')->nullable()->default(0)->after('city');
            $table->string('woreda')->nullable()->default("")->after('subcity');
            $table->string('house_no')->nullable()->default("")->after('woreda');
            $table->bigInteger('assigned_purchaser')->nullable()->default(0)->after('Reason');
            $table->string('purchase_payment_type')->nullable()->default("")->after('assigned_purchaser');
            $table->string('purchase_payment_term')->nullable()->default("")->after('purchase_payment_type');
            $table->bigInteger('activity')->nullable()->default(0)->after('purchase_payment_term');
            $table->bigInteger('assigned_sales_person')->nullable()->default(0)->after('activity');
            $table->string('old_code')->nullable()->default("")->after('IsWholesaleBefore');
            $table->string('code_mode')->nullable()->default("")->after('old_code');
            $table->boolean('is_contract_expired')->nullable()->default(false)->after('code_mode');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            //
            $table->dropColumn("entity");
            $table->dropColumn("is_foreigner");
            $table->dropColumn("sector");
            $table->dropColumn("city");
            $table->dropColumn("subcity");
            $table->dropColumn("woreda");
            $table->dropColumn("house_no");
            $table->dropColumn("assigned_purchaser");
            $table->dropColumn("purchase_payment_type");
            $table->dropColumn("purchase_payment_term");
            $table->dropColumn("activity");
            $table->dropColumn("assigned_sales_person");
            $table->dropColumn("old_code");
            $table->dropColumn("code_mode");
            $table->dropColumn("is_contract_expired");
        });
    }
}
