<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

// Shared hosting has no persistent workers. Hostinger cron runs `php artisan schedule:run` every
// minute; this drains the database queue for at most 50 seconds, then exits.
Schedule::command('queue:work database --stop-when-empty --max-time=50 --tries=5 --backoff=60')
    ->everyMinute()
    ->withoutOverlapping(5);

// Heartbeat so the admin can show "cron last ran" and alert when it stops.
Schedule::call(fn () => Cache::forever('cron:heartbeat', now()->toIso8601String()))->everyMinute();
