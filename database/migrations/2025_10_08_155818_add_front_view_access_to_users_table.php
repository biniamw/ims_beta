<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFrontViewAccessToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
             // Add front_view_access column with default value 0 (false)
            $table->boolean('front_view_access')->default(false)->after('remember_token');

            // Optional: Add index for better performance if you'll query by this field frequently
            $table->index('front_view_access');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the column and index if rolling back
            $table->dropIndex(['front_view_access']);
            $table->dropColumn('front_view_access');
        });
    }
}
