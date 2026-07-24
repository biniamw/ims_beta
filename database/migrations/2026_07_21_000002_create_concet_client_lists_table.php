<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The consent queue itself — one row per client/service still needing
 * consent. Referenced by clientController@sendConsent/checkConsent since
 * before this app had version control, but the table was never actually
 * created (all 3 prior migrations mentioning it are commented out). This
 * finally creates it, using the exact column set those methods already
 * assume (memberships_id, users_id, statuses_id, timer, service_type,
 * services_id, categories_id, concet_tablets_id), plus two additions:
 *  - store_devices_id (nullable): the paired-kiosk-device equivalent of
 *    concet_tablets_id, used by the Booking check-in auto-queue hook.
 *    References store_devices (purpose = 'consent') — Consent Kiosk
 *    tablets are paired through the same device table/Settings tab as
 *    Store Kiosk, not a separate one. concet_tablets_id is kept alongside
 *    (not replaced) purely so clientController@sendConsent's existing raw
 *    insert — which still writes that column — doesn't break; every
 *    paired kiosk shows the whole global queue regardless of which column
 *    populated it, so this is for audit trail, not filtering.
 *  - booking_services_id (nullable): lets the Booking check-in auto-queue
 *    hook dedupe/trace a queue entry back to the exact service it came
 *    from, without disturbing sendConsent's own manual-flow insert shape
 *    (which has no booking context and leaves this null).
 *
 * No hard foreign keys on memberships_id/services_id/categories_id —
 * matches how every existing read/write against this table already goes
 * through DB::table() raw queries rather than Eloquent relationships, and
 * avoids assuming those tables' PK column types line up exactly.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('concet_client_lists')) {
            return;
        }

        Schema::create('concet_client_lists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('memberships_id');
            $table->unsignedBigInteger('users_id')->nullable();
            // References the shared `statuses` table — id 9 = Active (used
            // here as "pending"), id 10 = Inactive ("completed"), the same
            // pair store_devices uses.
            $table->unsignedInteger('statuses_id')->default(9);
            $table->unsignedInteger('timer')->nullable()->default(5);
            $table->string('service_type', 20)->nullable();
            $table->unsignedBigInteger('services_id')->nullable();
            $table->unsignedBigInteger('categories_id')->nullable();
            $table->unsignedBigInteger('concet_tablets_id')->nullable();
            $table->unsignedBigInteger('store_devices_id')->nullable();
            $table->unsignedBigInteger('booking_services_id')->nullable();
            $table->timestamps();

            // No FK on users_id — the live `users` table has no usable
            // index on `id` in this environment (same reason
            // store_devices.created_by_user_id, its own users FK, isn't
            // actually enforced either), so the constraint just fails.
            $table->foreign('store_devices_id')->references('id')->on('store_devices')->nullOnDelete();
            $table->foreign('booking_services_id')->references('id')->on('booking_services')->nullOnDelete();

            $table->index(['statuses_id', 'memberships_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concet_client_lists');
    }
};
