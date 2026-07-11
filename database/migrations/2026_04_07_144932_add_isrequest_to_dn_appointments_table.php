<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dn_appointments', function (Blueprint $blueprint) {
            // Adding 'isrequest' after 'havecase' with a default of 0
            $blueprint->tinyInteger('isrequest')
                      ->default(0)
                      ->comment('0: No Request, 1: Requested')
                      ->after('havecase');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dn_appointments', function (Blueprint $blueprint) {
            $blueprint->dropColumn('isrequest');
        });
    }
};
