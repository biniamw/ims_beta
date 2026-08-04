<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomFieldsToPurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchaseorders', function (Blueprint $table) {
            $table->string('documentno')->nullable()->after('id');
            $table->string('paymenttype')->nullable()->after('documentno');
            // Foreign key referencing the users table for ordered_by
            $table->foreignId('ordered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('paymenttype');
            $table->text('header_text')->nullable()->after('ordered_by');
            $table->text('footer_text')->nullable()->after('header_text');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchaseorders', function (Blueprint $table) {

        $table->dropColumn([
                'documentno',
                'paymenttype',
                'ordered_by',
                'header_text',
                'footer_text',
            ]);

        });
    }
}
