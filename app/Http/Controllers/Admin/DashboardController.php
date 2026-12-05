<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screenshot;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $summary = Screenshot::query()
            ->selectRaw('COUNT(*) as total_count, COALESCE(SUM(file_size), 0) as total_bytes, COALESCE(SUM(views_count), 0) as total_views')
            ->first();

        $dailyCounts = Screenshot::query()
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        $activity = collect(range(13, 0))->map(function (int $daysAgo) use ($dailyCounts): array {
            $date = now()->subDays($daysAgo)->startOfDay();

            return [
                'label' => $date->format('M j'),
                'count' => (int) ($dailyCounts[$date->format('Y-m-d')] ?? 0),
            ];
        })->reverse()->values();

        return view('admin.dashboard', [
            'totalCount' => (int) ($summary->total_count ?? 0),
            'totalSize' => Screenshot::formatBytes((int) ($summary->total_bytes ?? 0)),
            'totalViews' => (int) ($summary->total_views ?? 0),
            'weekCount' => Screenshot::query()->where('created_at', '>=', now()->subDays(7))->count(),
            'recent' => Screenshot::query()->latest('id')->limit(5)->get(),
            'activity' => $activity,
        ]);
    }
}
