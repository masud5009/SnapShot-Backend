<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screenshot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ScreenshotController extends Controller
{
    /**
     * Display a paginated list of all uploaded screenshots.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $perPage = (int) config('snapshot.per_page', 20);

        $query = Screenshot::query()->latest('id');

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('client_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        $screenshots = $query->paginate($perPage)->withQueryString();

        $summary = Screenshot::query()
            ->selectRaw('COUNT(*) as total_count, COALESCE(SUM(file_size), 0) as total_bytes, COALESCE(SUM(views_count), 0) as total_views')
            ->first();

        return view('admin.screenshots.index', [
            'screenshots' => $screenshots,
            'search' => $search,
            'totalCount' => (int) ($summary->total_count ?? 0),
            'totalSize' => Screenshot::formatBytes((int) ($summary->total_bytes ?? 0)),
            'totalViews' => (int) ($summary->total_views ?? 0),
        ]);
    }

    /**
     * Delete a screenshot record and its stored image file.
     */
    public function destroy(Screenshot $screenshot): RedirectResponse
    {
        $disk = (string) config('snapshot.disk', 'local');

        if ($screenshot->disk_path !== '') {
            Storage::disk($disk)->delete($screenshot->disk_path);
        }

        $code = $screenshot->code;
        $screenshot->delete();

        return redirect()
            ->route('admin.screenshots.index')
            ->with('status', "Screenshot {$code} has been deleted.");
    }
}
