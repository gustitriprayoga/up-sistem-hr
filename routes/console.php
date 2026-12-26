<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cache may be unavailable while building/deploying (database not migrated
// yet), so fall back to defaults instead of breaking every artisan command.
try {
    $frequency = cache()->get('backup_schedule_frequency', 'daily');
    $time = cache()->get('backup_schedule_time', '01:00');
} catch (\Throwable) {
    $frequency = 'daily';
    $time = '01:00';
}

$event = Schedule::command('backup:run');

switch ($frequency) {
    case 'hourly':
        $event->hourly();
        break;
    case 'weekly':
        $event->weeklyOn(1, $time); // Every Monday
        break;
    case 'monthly':
        $event->monthlyOn(1, $time); // First day of every month
        break;
    case 'daily':
    default:
        $event->dailyAt($time);
        break;
}

// Schedule automatic daily master data synchronization (runs at 2 AM)
Schedule::command('sync:master-data')->dailyAt('02:00');
