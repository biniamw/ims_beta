<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSessionIdToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Core session identification
            $table->string('session_id')->nullable()->after('remember_token');
            $table->timestamp('last_activity_at')->nullable()->after('session_id');
            $table->timestamp('session_expires_at')->nullable()->after('last_activity_at');

            // Session status and security
            $table->enum('session_status', ['active', 'expired', 'locked', 'suspicious'])
                  ->default('active')
                  ->after('session_expires_at');

            $table->string('session_token')->nullable()->after('session_status');

            // Client information (consider JSON column for better flexibility)
            $table->json('session_meta')->nullable()->after('session_token');

            // Indexes for performance
            $table->index('session_id');
            $table->index('session_status');
            $table->index('session_expires_at');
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
            $table->dropColumn([
                'session_id',
                'last_activity_at',
                'session_expires_at',
                'session_status',
                'session_token',
                'session_meta'
            ]);

            $table->dropIndex(['session_id']);
            $table->dropIndex(['session_status']);
            $table->dropIndex(['session_expires_at']);
        });
    }
}
