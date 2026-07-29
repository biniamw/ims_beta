<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kiosk Items (services.blade.php's "Kiosk Items" modal — what actually
 * gets handed to the therapist for a treatment package) had been reusing
 * ingredients_services/ingredients_terapists, the recipe/cost-ingredient
 * tables store_service() writes — a different concept that happened to
 * share a shape. That conflation meant every recipe ingredient doubled as
 * a "kiosk item" and vice versa, with no way to tell them apart. This
 * table gives Kiosk Items its own storage, independent of any recipe/
 * ingredients_terapists header — a kiosk item belongs directly to a
 * service, nothing else.
 *
 * Column set/types mirror ingredients_services (qty/unit_cost as plain
 * int, matching how that table already stores them) purely so the
 * migrated controller code didn't have to change its arithmetic — not
 * because those types are ideal.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('service_kiosk_items')) {
            return;
        }

        Schema::create('service_kiosk_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('services_id');
            $table->unsignedBigInteger('regitems_id')->nullable();
            $table->integer('qty')->nullable();
            $table->integer('unit_cost')->nullable();
            $table->bigInteger('total_cost')->nullable();
            $table->string('units')->nullable();
            $table->boolean('is_issuable_to_therapist')->default(1);
            // References the shared `statuses` table — 9 = Active, 10 =
            // Inactive, same pair used everywhere else in this app.
            $table->unsignedInteger('statuses_id')->default(9);
            $table->unsignedBigInteger('users_id')->nullable();
            $table->timestamps();

            // No hard FKs — every read/write here goes through
            // DB::table() raw queries, not Eloquent relationships, same
            // as ingredients_services itself.
            $table->index('services_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_kiosk_items');
    }
};
