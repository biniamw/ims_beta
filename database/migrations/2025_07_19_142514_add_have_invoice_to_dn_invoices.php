<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHaveInvoiceToDnInvoices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dn_invoices', function (Blueprint $table) {
            $table->boolean('have_invoice')->default(false)->after('invoice_to');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dn_invoices', function (Blueprint $table) {
            $table->dropColumn('have_invoice');
        });
    }
}
