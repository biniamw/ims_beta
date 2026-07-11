<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        'App\Console\Commands\DayOffandLeave',
        'App\Console\Commands\GetPersonnelLog'
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('personnelLog:cron')->twiceDaily(12, 22)->timezone('Africa/Addis_Ababa');
        //$schedule->command('dayoffleave:cron')->dailyAt('01:00')->timezone('Africa/Addis_Ababa');
        $schedule->command('dayoffleave:cron')->hourly();
        //$schedule->command('database:backup')->hourly()->timezone('Africa/Addis_Ababa')->between('07:00', '19:00');
        //$schedule->command('daily:update')->daily();
        // $schedule->call(function () {
        //     $curdate=Carbon::today()->toDateString();
        //     DB::table('applications')->where('ExpiryDate','<=',$curdate)->update(['Status'=>"Expired"]);
        // })->everyMinute();  
        $schedule->call(function () {
            $curdate=Carbon::today()->toDateString();
            //DB::table('applications')->where('ExpiryDate','<',$curdate)->update(['Status'=>"Expired"]);
            DB::table('appconsolidates')->where('ExpiryDate','<',$curdate)->update(['Status'=>"Expired"]);
        })->dailyAt('00:00')->timezone('Africa/Addis_Ababa');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
