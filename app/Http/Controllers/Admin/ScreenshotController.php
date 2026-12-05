<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screenshot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScreenshotController extends Controller
{
    private const SORTS = ['newest', 'oldest', 'views', 'size'];

    /**
     * Display a paginated, filterable list of all uploaded screenshots.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $perPage = (int) config('snapshot.per_page', 20);

        [$query] = $this->filteredQuery($filters);

        $screenshots = $query->paginate($perPage)->withQueryString();

        $storedIps = Screenshot::query()
            ->whereNotNull('ip_address')
            ->where('ip_address', '!=', '')
            ->distinct()
            ->orderBy('ip_address')
            ->pluck('ip_address');

        return view('admin.screenshots.index', [
            'screenshots' => $screenshots,
            'storedIps' => $storedIps,
            ...$filters,
        ]);
    }

    /**
     * Stream a CSV export of the currently filtered screenshots.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        [, $filtersApplied] = $this->filteredQuery($filters);

        $filename = 'snapshots-export-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($filtersApplied): void {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Code', 'Share URL', 'Original Name', 'Dimensions', 'Size Bytes',
                'Client ID', 'IP Address', 'Views', 'Uploaded At', 'Expires At',
            ]);

            $filtersApplied->orderByDesc('id')->each(function (Screenshot $shot) use ($out): void {
                fputcsv($out, [
                    $shot->code,
                    $shot->shareUrl(),
                    $shot->original_name,
                    $shot->width && $shot->height ? $shot->width.'x'.$shot->height : '',
                    $shot->file_size,
                    $shot->client_id,
                    $shot->ip_address,
                    $shot->views_count,
                    $shot->created_at?->format('Y-m-d H:i:s'),
                    $shot->expires_at?->format('Y-m-d H:i:s'),
                ]);
            });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Delete a screenshot record and its stored image file.
     */
    public function destroy(Screenshot $screenshot): RedirectResponse
    {
        $code = $screenshot->code;
        $this->deleteScreenshot($screenshot);

        return redirect()
            ->route('admin.screenshots.index')
            ->with('status', "Screenshot {$code} has been deleted.");
    }

    /**
     * Delete multiple screenshots at once.
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'max:500'],
            'ids.*' => ['integer', 'exists:screenshots,id'],
        ]);

        $screenshots = Screenshot::whereIn('id', $validated['ids'])->get();
        $count = $screenshots->count();

        $screenshots->each(fn (Screenshot $screenshot) => $this->deleteScreenshot($screenshot));

        return redirect()
            ->route('admin.screenshots.index')
            ->with('status', "{$count} screenshot(s) have been deleted.");
    }

    /**
     * Parse and validate filter inputs from the query string.
     *
     * @return array{q: string, ip: string, date_from: string, date_to: string, sort: string}
     */
    private function filters(Request $request): array
    {
        return [
            'q' => trim((string) $request->query('q', '')),
            'ip' => trim((string) $request->query('ip', '')),
            'date_from' => $this->validDate($request->query('date_from')) ?? '',
            'date_to' => $this->validDate($request->query('date_to')) ?? '',
            'sort' => in_array($request->query('sort'), self::SORTS, true) ? $request->query('sort') : 'newest',
        ];
    }

    /**
     * Apply the validated filters to a fresh query.
     *
     * @return array{0: Builder, 1: Builder} The base query and the query with filters applied.
     */
    private function filteredQuery(array $filters): array
    {
        $query = Screenshot::query();
        $filtered = (clone $query);

        if ($filters['q'] !== '') {
            $search = $filters['q'];
            $filtered->where(function (Builder $builder) use ($search): void {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('client_id', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%");
            });
        }

        if ($filters['ip'] !== '') {
            $filtered->where('ip_address', $filters['ip']);
        }

        if ($filters['date_from'] !== '') {
            $filtered->whereDate('created_at', '>=', $filters['date_from']);
        }

        if ($filters['date_to'] !== '') {
            $filtered->whereDate('created_at', '<=', $filters['date_to']);
        }

        match ($filters['sort']) {
            'oldest' => $filtered->oldest('id'),
            'views' => $filtered->orderByDesc('views_count')->latest('id'),
            'size' => $filtered->orderByDesc('file_size')->latest('id'),
            default => $filtered->latest('id'),
        };

        return [$query, $filtered];
    }

    /**
     * Delete a screenshot's stored file and database record.
     */
    private function deleteScreenshot(Screenshot $screenshot): void
    {
        $disk = (string) config('snapshot.disk', 'local');

        if ($screenshot->disk_path !== '') {
            Storage::disk($disk)->delete($screenshot->disk_path);
        }

        $screenshot->delete();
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
