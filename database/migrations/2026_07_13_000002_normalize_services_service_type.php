<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Every existing service currently has service_type NULL or the
     * (no-longer-selectable) 'Salon & Spa' — the Add Booking service
     * dropdown has never actually been scoped by it. Classified here from
     * each service's own category, using its category's root group:
     * 53 ("Rue Salon") and 56 ("Hair Salon") are both salon-side roots,
     * 54 ("Rue Spa") is the spa-side root — the category tree has two
     * disconnected salon roots, not one, which the rest of the app's
     * hardcoded `categories_id = 53/54` checks don't account for either;
     * worth revisiting separately. A small number of services sit under
     * categories with no clean root (e.g. "General Admission", "Spa And
     * Salon") — those fall back to a keyword match on the category name.
     */
    public function up(): void
    {
        if (!Schema::hasTable('services') || !Schema::hasColumn('services', 'service_type')) {
            return;
        }

        $salonCategoryIds = DB::table('categories')->whereIn('categories_id', [53, 56])->pluck('id');
        $spaCategoryIds = DB::table('categories')->where('categories_id', 54)->pluck('id');

        // Plain whereNotIn() silently excludes NULL rows — standard SQL
        // "NULL NOT IN (...)" evaluates to unknown, not true — which would
        // skip every currently-untouched service (they're all NULL right
        // now) instead of classifying them. Wrapped so NULL is explicitly
        // included alongside the "not already clean" case.
        $notAlreadyClean = function ($query) {
            $query->whereNull('service_type')->orWhereNotIn('service_type', ['salon', 'spa', 'gym', 'clinic']);
        };

        DB::table('services')
            ->where($notAlreadyClean)
            ->whereIn('categories_id', $salonCategoryIds)
            ->update(['service_type' => 'salon']);

        DB::table('services')
            ->where($notAlreadyClean)
            ->whereIn('categories_id', $spaCategoryIds)
            ->update(['service_type' => 'spa']);

        $remaining = DB::table('services')
            ->leftJoin('categories', 'services.categories_id', '=', 'categories.id')
            ->where($notAlreadyClean)
            ->select('services.id', 'categories.Name as category_name')
            ->get();

        foreach ($remaining as $service) {
            $name = strtolower($service->category_name ?? '');
            $type = null;

            if (str_contains($name, 'gym') || str_contains($name, 'admission') || str_contains($name, 'fitness')) {
                $type = 'gym';
            } elseif (str_contains($name, 'salon')) {
                $type = 'salon';
            } elseif (str_contains($name, 'spa')) {
                $type = 'spa';
            }

            if ($type) {
                DB::table('services')->where('id', $service->id)->update(['service_type' => $type]);
            }
        }
    }

    /**
     * Not a true revert — the original data was just NULL/'Salon & Spa'
     * with no distinction worth preserving, so this simply clears the
     * column back to NULL rather than reconstructing the original values.
     */
    public function down(): void
    {
        if (!Schema::hasTable('services') || !Schema::hasColumn('services', 'service_type')) {
            return;
        }

        DB::table('services')->update(['service_type' => null]);
    }
};
