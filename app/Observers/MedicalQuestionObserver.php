<?php
namespace App\Observers;

use Illuminate\Support\Facades\Cache;

class MedicalQuestionObserver
{
    /**
     * Clear all cached medical questionnaire structural assets.
     */
    public function clearQuestionnaireCache(): void
    {
        Cache::forget('appointments_medical_questions_concent');
        Cache::forget('appointments_services_list');
        Cache::forget('appointments_categories_list');
    }

    public function saved(): void
    {
        $this->clearQuestionnaireCache();
    }

    public function deleted(): void
    {
        $this->clearQuestionnaireCache();
    }
}
