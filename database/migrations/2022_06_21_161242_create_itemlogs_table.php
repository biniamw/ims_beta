<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemlogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void $table->double('averageCost')->nullable()->default(0)->after('MaxCost');
     */
    public function up()
    {
        Schema::create('itemlogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regitem_id')->constrained();
            $table->double('retailprice',15,2)->nullable()->default(0);
            $table->double('wholesaleprice',15,2)->nullable()->default(0);
            $table->double('newretailprice',15,2)->nullable()->default(0);
            $table->double('newwholesaleprice',15,2)->nullable()->default(0);
            $table->integer('type',)->default(0);
            $table->integer('percent',)->default(0);
            $table->string('changedby')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('itemlogs');
    }
}
