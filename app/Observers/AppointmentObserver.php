<?php

namespace App\Observers;

use App\Models\Clinic\DN_Appointment;
use Illuminate\Support\Facades\Cache;

class AppointmentObserver
{
    /**
     * Handle the DN_Appointment "created" event.
     *
     * @param  \App\Models\Clinic\DN_Appointment  $dN_Appointment
     * @return void
     */
    public function created(DN_Appointment $appointment): void
    {
        // Automatically invalidate cache when a new appointment is booked
        Cache::forget('appointments_summary_counts');
    }

    /**
     * Handle the DN_Appointment "updated" event.
     *
     * @param  \App\Models\Clinic\DN_Appointment  $dN_Appointment
     * @return void
     */
    public function updated(DN_Appointment $appointment): void
    {
        // Invalidate cache if a status changes
        if ($appointment->isDirty('status')) {
            Cache::forget('appointments_summary_counts');
        }
    }

    /**
     * Handle the DN_Appointment "deleted" event.
     *
     * @param  \App\Models\Clinic\DN_Appointment  $dN_Appointment
     * @return void
     */
    public function deleted(DN_Appointment $appointment): void
        {
            Cache::forget('appointments_summary_counts');
        }

    /**
     * Handle the DN_Appointment "restored" event.
     *
     * @param  \App\Models\Clinic\DN_Appointment  $dN_Appointment
     * @return void
     */
    public function restored(DN_Appointment $dN_Appointment)
    {
        //
    }

    /**
     * Handle the DN_Appointment "force deleted" event.
     *
     * @param  \App\Models\Clinic\DN_Appointment  $dN_Appointment
     * @return void
     */
    public function forceDeleted(DN_Appointment $dN_Appointment)
    {
        //
    }
}
