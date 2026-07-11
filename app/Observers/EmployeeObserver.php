<?php

namespace App\Observers;

use App\Models\employe;
use Illuminate\Support\Facades\Cache;

class EmployeeObserver
{
    /**
     * Handle the employe "created" event.
     *
     * @param  \App\Models\employe  $employe
     * @return void
     */
    public function saved(employe $employee): void
    {
        Cache::forget('appointments_active_employees');
    }

    /**
     * Handle the employe "updated" event.
     *
     * @param  \App\Models\employe  $employe
     * @return void
     */
    public function updated(employe $employe)
    {
        //
    }

    /**
     * Handle the employe "deleted" event.
     *
     * @param  \App\Models\employe  $employe
     * @return void
     */
  public function deleted(employe $employee): void
    {
        Cache::forget('appointments_active_employees');
    }

    /**
     * Handle the employe "restored" event.
     *
     * @param  \App\Models\employe  $employe
     * @return void
     */
    public function restored(employe $employe)
    {
        //
    }

    /**
     * Handle the employe "force deleted" event.
     *
     * @param  \App\Models\employe  $employe
     * @return void
     */
    public function forceDeleted(employe $employe)
    {
        //
    }
}
