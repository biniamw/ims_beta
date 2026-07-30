<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Clinic\{ DN_Appointment,DN_Patient,DN_medical_question};
use App\Models\{employe,Regitem,Country,City,Subcity};
use App\Observers\AppointmentObserver;
use App\Observers\PatientObserver;
use App\Observers\EmployeeObserver;
use App\Observers\RegitemObserver;
use App\Observers\MedicalQuestionObserver;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultstringLength(191);
        $this->validateUniqueSpaceCheck();
    }

    public function validateUniqueSpaceCheck()
    {
        Validator::extend('unique_space_check', function($attribute, $value, $parameters)
        {
            $attribute = (isset($parameters[1])) ? $parameters[1] : $attribute;

            $value = trim(preg_replace('/\s\s+/', ' ', $value));

            $check = DB::table($parameters[0])->where($attribute, $value)->count();

            return ($check > 0) ? false : true;

        }, 'The :attribute has already been taken.');
    }
}
