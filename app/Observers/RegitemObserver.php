<?php

namespace App\Observers;

use App\Models\Regitem;
use Illuminate\Support\Facades\Cache;

class RegitemObserver
{
    /**
     * Handle the Regitem "created" event.
     *
     * @param  \App\Models\Regitem  $regitem
     * @return void
     */
    public function saved(Regitem $item): void
    {
        Cache::forget('appointments_regitems_all');
        Cache::forget('services_regitems_with_uom');
    }

    /**
     * Handle the Regitem "updated" event.
     *
     * @param  \App\Models\Regitem  $regitem
     * @return void
     */
    public function updated(Regitem $regitem)
    {
        //
    }

    /**
     * Handle the Regitem "deleted" event.
     *
     * @param  \App\Models\Regitem  $regitem
     * @return void
     */
    public function deleted(Regitem $item): void
    {
        Cache::forget('appointments_regitems_all');
        Cache::forget('services_regitems_with_uom');
    }

    /**
     * Handle the Regitem "restored" event.
     *
     * @param  \App\Models\Regitem  $regitem
     * @return void
     */
    public function restored(Regitem $regitem)
    {
        //
    }

    /**
     * Handle the Regitem "force deleted" event.
     *
     * @param  \App\Models\Regitem  $regitem
     * @return void
     */
    public function forceDeleted(Regitem $regitem)
    {
        //
    }
}
