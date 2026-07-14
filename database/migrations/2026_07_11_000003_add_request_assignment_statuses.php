<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('statuses')->updateOrInsert(
            ['id' => 30],
            ['StatusName' => 'R', 'IsActive' => 1]
        );
        DB::table('statuses')->updateOrInsert(
            ['id' => 31],
            ['StatusName' => 'A', 'IsActive' => 1]
        );
    }

    public function down(): void
    {
        DB::table('statuses')->whereIn('id', [30, 31])->delete();
    }
};
