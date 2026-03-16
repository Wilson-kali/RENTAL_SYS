<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected $commands = [
        Commands\DemoCron::class,
        Commands\smsCron::class,
    ];
    protected function schedule(Schedule $schedule)
    {
       //php artisan make:command DemoCron --command=demo:cron
        $schedule->command('demo:cron')
                ->everyMinute();
        // $schedule->command('sms:cron')
        //         //->everyMinute();
        //         ->monthly();
                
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



