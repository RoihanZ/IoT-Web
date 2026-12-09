<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// ========================================
// INSPIRE
// ========================================

Artisan::command(
    'inspire',
    function () {
        $this->comment(
            Inspiring::quote()
        );
    }
)->purpose(
    'Display an inspiring quote'
);

Schedule::command(
    'commands:check-timeout'
)->everySecond();

Schedule::command(
    'feeding:process'
)->everyMinute();

Schedule::command(
    'mqtt:check-offline'
)->everyMinute();
