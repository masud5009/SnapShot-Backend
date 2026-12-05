<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// The scheduler ticks hourly and the `when()` gate checks the configured
// interval from Settings, so an admin changing the frequency takes effect
// on the next tick without a restart. The prune command itself deletes in
// chunks, so millions of expired rows never exhaust memory.
Schedule::command('screenshots:prune-expired')->hourly()->when(function (): bool {
    $interval = max(1, min(24, (int) Setting::get('prune_interval_hours', '1')));

    return ((int) now()->format('G')) % $interval === 0;
});
