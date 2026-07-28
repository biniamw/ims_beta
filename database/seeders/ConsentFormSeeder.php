<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Demo/test data — one general Consent Form for Spa and one for Salon, each
 * with 10 realistic intake questions, scoped to a real, high-volume
 * category of that type (Massage service for spa, Hair Salon for salon)
 * rather than one narrow service, since getConsentData()/checkConsent()
 * match strictly by categories_id/services_id — there's no "applies to
 * every spa service" option in this schema, so a broad, commonly-booked
 * category is the closest equivalent.
 *
 * Also queues one pending concet_client_lists entry per type (against a
 * real membership) so there's something to actually see on /consent-kiosk
 * right away, without needing a live booking check-in first.
 *
 * Idempotent: skips a type entirely if a concet_spas row for that
 * categories_id already exists, so re-running this doesn't duplicate forms
 * or pile up extra queue entries.
 *
 * Run with: php artisan db:seed --class=ConsentFormSeeder
 */
class ConsentFormSeeder extends Seeder
{
    /** English — see config('spa.languages_spa') */
    private const LANGUAGE_ENGLISH = 2;

    private const QUESTIONS = [
        ['question' => 'Are you currently pregnant or nursing?', 'type' => 'radio'],
        ['question' => 'Do you have any known allergies (e.g. to oils, latex, fragrances)?', 'type' => 'radio'],
        ['question' => 'Have you had any recent surgeries or medical procedures in the last 6 months?', 'type' => 'radio'],
        ['question' => 'Do you have any skin conditions or sensitivities (e.g. eczema, psoriasis)?', 'type' => 'radio'],
        ['question' => 'Are you currently taking any medications that may affect your skin or circulation?', 'type' => 'radio'],
        ['question' => 'Do you have any cardiovascular conditions or high blood pressure?', 'type' => 'radio'],
        ['question' => 'Have you consumed alcohol in the last 24 hours?', 'type' => 'radio'],
        ['question' => 'Please list any medical conditions your therapist/stylist should be aware of.', 'type' => 'text'],
        ['question' => 'Do you consent to photography/video being taken for training or marketing purposes?', 'type' => 'radio'],
        ['question' => 'Emergency contact name and phone number.', 'type' => 'text'],
    ];

    public function run(): void
    {
        if (!Schema::hasTable('concet_spas') || !Schema::hasTable('categories') || !Schema::hasTable('services')) {
            return;
        }

        $user = DB::table('users')->orderBy('id')->first();

        $this->seedForType('spa', 'Massage service', $user->id ?? null);
        $this->seedForType('salon', 'Hair Salon', $user->id ?? null);
    }

    private function seedForType(string $serviceType, string $categoryName, ?int $userId): void
    {
        $category = DB::table('categories')
            ->where('Name', $categoryName)
            ->first();

        if (!$category) {
            optional($this->command)->warn("ConsentFormSeeder: category '{$categoryName}' not found, skipping {$serviceType}.");
            return;
        }

        $alreadySeeded = DB::table('concet_spas')->where('categories_id', $category->id)->exists();

        if ($alreadySeeded) {
            optional($this->command)->info("ConsentFormSeeder: {$serviceType} consent form already exists for '{$categoryName}', skipping.");
            return;
        }

        $now = now();
        $spaId = DB::table('concet_spas')->insertGetId([
            'language' => self::LANGUAGE_ENGLISH,
            'title' => ucfirst($serviceType) . ' Consent Form',
            'description' => 'General intake and consent questionnaire for ' . $categoryName . ' clients.',
            'service_type' => $serviceType,
            'categories_id' => $category->id,
            'services_id' => null,
            'statuses_id' => 9,
            'users_id' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach (self::QUESTIONS as $q) {
            $questionId = DB::table('concet_spa_questions')->insertGetId([
                'question' => $q['question'],
                'required' => '1',
                'type' => $q['type'],
                'concet_spas_id' => $spaId,
                'statuses_id' => 9,
                'users_id' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($q['type'] === 'radio') {
                foreach (['Yes', 'No'] as $optionName) {
                    DB::table('concet_spa_questions_options')->insert([
                        'name' => $optionName,
                        'concet_spa_questions_id' => $questionId,
                        'required' => '0',
                        'type' => 'radio',
                        'statuses_id' => 9,
                        'users_id' => $userId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        optional($this->command)->info("ConsentFormSeeder: created {$serviceType} consent form (#{$spaId}) with " . count(self::QUESTIONS) . " questions for '{$categoryName}'.");

        $this->queueTestClient($serviceType, $category->id, $userId);
    }

    /**
     * One pending concet_client_lists entry per type, against a real
     * membership, so /consent-kiosk has something to show immediately —
     * checkConsent() lists every statuses_id=9 entry regardless of which
     * device polls (device pairing is currently a no-op there), so this
     * shows up on any paired kiosk right away.
     */
    private function queueTestClient(string $serviceType, int $categoriesId, ?int $userId): void
    {
        if (!Schema::hasTable('concet_client_lists')) {
            return;
        }

        $member = DB::table('memberships')->orderBy('id')->skip($serviceType === 'salon' ? 1 : 0)->first();

        if (!$member) {
            return;
        }

        $alreadyQueued = DB::table('concet_client_lists')
            ->where('memberships_id', $member->id)
            ->where('categories_id', $categoriesId)
            ->where('statuses_id', 9)
            ->exists();

        if ($alreadyQueued) {
            return;
        }

        DB::table('concet_client_lists')->insert([
            'memberships_id' => $member->id,
            'users_id' => $userId,
            'statuses_id' => 9,
            'timer' => 5,
            'service_type' => $serviceType,
            'services_id' => null,
            'categories_id' => $categoriesId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
