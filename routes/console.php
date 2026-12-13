<?php

// Test with:
// php artisan schedule:work
// db:populate-newsletters 1 --status=pending

use Illuminate\Support\Facades\Schedule;

// App timezone
Schedule::timezone(config('app.timezone'));

// Pakowanie z bazy do plików tekstowych (co minutę)
// Schedule::command('newsletter:prepare')->everyMinute()->withoutOverlapping()->onOneServer();

// Wpychanie paczki tekstowej do kolejki bazy (co minutę)
// Schedule::command('newsletter:send')->everyMinute()->withoutOverlapping()->onOneServer();

// Kolejka EMAILS, DEFAULT (szybkie zadania, max 55 sekund)
// Worker działa max 55 sekund (--max-time=), pojedynczy job może działać max 50 sekund
// Schedule::command('queue:work --queue=emails,default --max-time=55 --timeout=50 --tries=3 --backoff=30 --stop-when-empty')->everyMinute()->withoutOverlapping(5)->onOneServer(); // Tutaj 5 minut

// Kolejka HIGH (długie zadania, max 11 min)
// Worker działa max 11 minut (--max-time=), pojedynczy job może działać max 10 minut (--timeout)
// Schedule::command('queue:work --queue=high --max-time=660 --timeout=600 --tries=2 --backoff=30 --memory=128')->everyMinute()->withoutOverlapping(25)->onOneServer(); // Blokada na 25 minut, bo worker może działać do 11 minut
