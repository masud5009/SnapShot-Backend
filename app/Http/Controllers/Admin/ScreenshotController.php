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
    private const SORTS = ['newest', 'oldest', 'views', 'size'];

    /**
     * Display a paginated, filterable list of all uploaded screenshots.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $ip = trim((string) $request->query('ip', ''));
        $dateFrom = $this->validDate($request->query('date_from'));
        $dateTo = $this->validDate($request->query('date_to'));
        $sort = in_array($request->query('sort'), self::SORTS, true) ? $request->query('sort') : 'newest';
        $perPage = (int) config('snapshot.per_page', 20);

        $query = Screenshot::query();

        match ($sort) {
            'oldest' => $query->oldest('id'),
            'views' => $query->orderByDesc('views_count')->latest('id'),
            'size' => $query->orderByDesc('file_size')->latest('id'),
            default => $query->latest('id'),
        };

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('client_id', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        if ($ip !== '') {
            $query->where('ip_address', $ip);
        }

        if ($dateFrom !== null) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo !== null) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $screenshots = $query->paginate($perPage)->withQueryString();

        $storedIps = Screenshot::query()
            ->whereNotNull('ip_address')
            ->where('ip_address', '!=', '')
            ->distinct()
            ->orderBy('ip_address')
            ->pluck('ip_address');

        return view('admin.screenshots.index', [
            'screenshots' => $screenshots,
            'search' => $search,
            'ip' => $ip,
            'dateFrom' => $dateFrom ?? '',
            'dateTo' => $dateTo ?? '',
            'sort' => $sort,
            'storedIps' => $storedIps,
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

    /**
     * Normalize a query-string date, returning null when absent or invalid.
     */
    private function validDate(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : '';

        if ($value === '') {
            return null;
        }

        $date = \DateTime::createFromFormat('Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }
}
