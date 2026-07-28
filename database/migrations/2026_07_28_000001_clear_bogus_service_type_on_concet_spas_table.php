<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * concet_spas.service_type was meant to hold a real type (spa/salon/gym/
 * clinic) but the Add Consent Form was actually saving the Service-vs-
 * Category radio choice into it instead ("service"/"category" literal
 * strings — see spa\clientController::store_questions()). Now that the
 * column means what its name says, those old values are meaningless
 * (there's no reliable way to infer which real type an existing record
 * should have), so they're cleared to null rather than left holding a
 * value that would be misread as a type in the new Consent Type filter.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('concet_spas') || !Schema::hasColumn('concet_spas', 'service_type')) {
            return;
        }

        DB::table('concet_spas')
            ->whereIn('service_type', ['service', 'category'])
            ->update(['service_type' => null]);
    }

    public function down(): void
    {
        // Not reversible — the original "service"/"category" values this
        // clears were never meaningful as a type in the first place.
    }
};
