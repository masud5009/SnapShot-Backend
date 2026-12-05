<?php

namespace App\Http\Controllers;

use App\Models\Screenshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShareController extends Controller
{
    /**
     * Render the public share page for a screenshot.
     */
    public function show(string $code): View
    {
        $screenshot = Screenshot::where('code', $code)->firstOrFail();

        if ($screenshot->isExpired()) {
            abort(404);
        }

        $disk = (string) config('snapshot.disk', 'local');

        if (! Storage::disk($disk)->exists($screenshot->disk_path)) {
            abort(404);
        }

        $screenshot->increment('views_count');

        return view('share.show', [
            'screenshot' => $screenshot->fresh(),
        ]);
    }

    /**
     * Stream the raw screenshot file directly from storage without symlinks.
     */
    public function raw(Request $request, string $code): StreamedResponse
    {
        $screenshot = Screenshot::where('code', $code)->firstOrFail();

        if ($screenshot->isExpired()) {
            abort(404);
        }

        $disk = (string) config('snapshot.disk', 'local');

        if (! Storage::disk($disk)->exists($screenshot->disk_path)) {
            abort(404);
        }

        $ext = pathinfo($screenshot->disk_path, PATHINFO_EXTENSION) ?: 'png';
        $filename = "SnapShot-{$screenshot->code}.{$ext}";
        $isDownload = $request->boolean('download');

        $headers = [
            'Content-Type' => $screenshot->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ];

        if (! $isDownload) {
            $headers['Cache-Control'] = 'public, max-age=31536000, immutable';
        }

        return Storage::disk($disk)->response(
            $screenshot->disk_path,
            $filename,
            $headers,
            $isDownload ? 'attachment' : 'inline',
        );
    }
}
