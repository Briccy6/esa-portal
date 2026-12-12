<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\SendExamPassword::class,
       \App\Console\Commands\FixStorageLink::class,
       \App\Console\Commands\RolloverAcademicYear::class,
       \App\Console\Commands\DebugReportCardStudents::class,

    ];

    protected function schedule(Schedule $schedule)
    {
        $schedule->command('exam:send-passwords')->daily();
    }
}