<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Display the admin settings page.
     */
    public function index(): View
    {
        return view('admin.settings', [
            'retentionDays' => Setting::retentionDays(),
            'pruneInterval' => Setting::pruneIntervalHours(),
            'basePath' => base_path(),
        ]);
    }

    /**
     * Persist the admin settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'retention_days' => ['required', 'integer', 'between:0,3650'],
            'prune_interval_hours' => ['required', 'integer', 'in:1,6,12,24'],
        ]);

        Setting::set('retention_days', (string) $validated['retention_days']);
        Setting::set('prune_interval_hours', (string) $validated['prune_interval_hours']);

        $days = (int) $validated['retention_days'];
        $interval = (int) $validated['prune_interval_hours'];

        return back()->with('status', $days === 0
            ? 'Retention disabled. Screenshots are kept forever.'
            : "Screenshots are deleted after {$days} day(s); cleanup runs ".$this->intervalLabel($interval).'.');
    }

    /**
     * Human-readable label for a cleanup interval.
     */
    private function intervalLabel(int $hours): string
    {
        return match ($hours) {
            1 => 'every hour',
            24 => 'once a day',
            default => 'every '.$hours.' hours',
        };
    }
}
