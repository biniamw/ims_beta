<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewcolumnToPurchasevaulations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchasevaulations', function (Blueprint $table) {
            $table->string('source')->nullable()->after('petype');
            $table->string('commudtytype')->nullable()->after('source');
            $table->string('itemtype')->nullable()->after('commudtytype');
            $table->string('coffeesource')->nullable()->after('itemtype');
            $table->foreignId('department_id')->constrained()->after('coffeesource');
            $table->foreignId('user_id')->constrained()->after('department_id');
            $table->foreignId('store_id')->constrained()->after('user_id');
            $table->string('currency')->nullable()->after('store_id');
            $table->string('contingency')->nullable()->after('currency');
            $table->string('isapproved')->nullable()->after('contingency');
            $table->string('isorganic')->nullable()->after('isapproved');
            $table->string('coffestat')->nullable()->after('isorganic');
            $table->string('priority')->nullable()->after('coffestat');
            $table->string('requiredate')->nullable()->after('priority');
            $table->string('memo')->nullable()->after('requiredate');
            $table->string('totalprice')->nullable()->after('memo');
            $table->string('totalewithcontingency')->nullable()->after('totalprice');
            $table->string('net')->nullable()->after('totalewithcontingency');
            $table->string('cropyear')->nullable()->after('net');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchasevaulations', function (Blueprint $table) {
            $table->dropColumn(['source','commudtytype','itemtype','coffeesource','department_id','user_id','store_id',
                                'currency','contingency','isapproved','isorganic','coffestat','priority','requiredate',
                                'memo','totalprice','totalewithcontingency','net','cropyear'
                            ]);
        });
    }
}
