<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Inspiring quote command
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ==============================================
// SCHEDULED NOTIFICATION COMMANDS
// ==============================================

// Send notifications when elections start (check every minute)
Schedule::command('elections:send-start-notifications')->everyMinute();

// Send voting reminders to users who haven't voted (check every minute)
Schedule::command('elections:send-reminders')->everyMinute();

// Send election results when elections end (check every minute)
Schedule::command('elections:send-results')->everyMinute();

// Optional: Send daily reminders at 9:00 AM for elections ending soon
Schedule::command('elections:send-reminders')->dailyAt('09:00');

// Optional: Send weekly summary every Monday at 8:00 AM
// Schedule::command('elections:send-summary')->weekly()->mondays()->at('08:00');

// Send notifications when elections start (check every minute)
Schedule::command('elections:send-opened-notifications')->everyMinute();

// Send 2-hour reminders (check every minute)
Schedule::command('elections:send-2hour-reminders')->everyMinute();

// Send 30-minute reminders (check every minute)
Schedule::command('elections:send-30min-reminders')->everyMinute();