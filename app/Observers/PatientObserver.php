<?php

namespace App\Observers;

use App\Models\Clinic\DN_Patient;
use Illuminate\Support\Facades\Cache;

class PatientObserver
{
    /**
     * Handle the DN_Patient "created" event.
     *
     * @param  \App\Models\Clinic\DN_Patient  $dN_Patient
     * @return void
     */
    public function saved(DN_Patient $patient): void
    {
        Cache::forget('appointments_recent_patients');
    }
    /**
     * Handle the DN_Patient "updated" event.
     *
     * @param  \App\Models\DN_Patient  $dN_Patient
     * @return void
     */
    public function updated(DN_Patient $dN_Patient)
    {
        //
    }

    /**
     * Handle the DN_Patient "deleted" event.
     *
     * @param  \App\Models\DN_Patient  $dN_Patient
     * @return void
     */
    public function deleted(DN_Patient $patient): void
    {
        Cache::forget('appointments_recent_patients');
    }

    /**
     * Handle the DN_Patient "restored" event.
     *
     * @param  \App\Models\DN_Patient  $dN_Patient
     * @return void
     */
    public function restored(DN_Patient $dN_Patient)
    {
        //
    }

    /**
     * Handle the DN_Patient "force deleted" event.
     *
     * @param  \App\Models\DN_Patient  $dN_Patient
     * @return void
     */
    public function forceDeleted(DN_Patient $dN_Patient)
    {
        //
    }
}
