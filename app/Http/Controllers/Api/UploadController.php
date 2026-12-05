<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Models\Screenshot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    /**
     * Handle an incoming screenshot upload from the SnapShot desktop client.
     */
    public function __invoke(Request $request): JsonResponse
    {
        if (! $this->authorizeUpload($request)) {
            return response()->json(['message' => 'Invalid upload key.'], 401);
        }

        $maxKb = (int) config('snapshot.max_upload_kb', 20480);

        $validated = $request->validate([
            'image' => ['required', 'file', 'image', 'mimes:png,jpg,jpeg,webp', "max:{$maxKb}"],
        ]);

        $file = $validated['image'];
        $disk = (string) config('snapshot.disk', 'local');
        $code = $this->generateUniqueCode();
        $ext = strtolower($file->extension() ?: 'png');
        $directory = trim((string) config('snapshot.directory', 'snapshots'), '/').'/'.now()->format('Y/m');
        $filename = "{$code}.{$ext}";

        $dimensions = @getimagesize($file->getRealPath());
        $width = is_array($dimensions) ? (int) $dimensions[0] : null;
        $height = is_array($dimensions) ? (int) $dimensions[1] : null;

        $diskPath = $file->storeAs($directory, $filename, $disk);
        if ($diskPath === false) {
            return response()->json(['message' => 'Could not save uploaded image.'], 500);
        }

        try {
            $retentionDays = \App\Models\Setting::retentionDays();

            $screenshot = Screenshot::create([
                'code' => $code,
                'disk_path' => $diskPath,
                'original_name' => Str::limit((string) $file->getClientOriginalName(), 255, ''),
                'mime_type' => (string) ($file->getMimeType() ?: 'image/png'),
                'file_size' => (int) $file->getSize(),
                'width' => $width,
                'height' => $height,
                'client_id' => $this->sanitizeHeader($request->header('X-Client-Id'), 64),
                'ip_address' => $request->ip(),
                'user_agent' => $this->sanitizeHeader($request->userAgent(), 255),
                'expires_at' => $retentionDays > 0 ? now()->addDays($retentionDays) : null,
            ]);
        } catch (\Throwable $e) {
            Storage::disk($disk)->delete($diskPath);

            throw $e;
        }

        return response()->json([
            'url' => route('share.show', ['code' => $screenshot->code]),
        ], 201);
    }

    /**
     * Verify the upload key against managed API keys first, then the
     * legacy configured shared key.
     */
    private function authorizeUpload(Request $request): bool
    {
        $providedKey = (string) $request->header('X-SnapShot-Key', '');

        if ($providedKey === '') {
            return false;
        }

        $managedKey = ApiKey::match($providedKey);

        if ($managedKey !== null) {
            $managedKey->forceFill(['last_used_at' => now()])->save();

            return true;
        }

        $expectedKey = (string) config('snapshot.api_key', '');

        return $expectedKey !== '' && hash_equals($expectedKey, $providedKey);
    }

    private function generateUniqueCode(): string
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $code = Str::random(8);
            if (! Screenshot::where('code', $code)->exists()) {
                return $code;
            }
        }

        return Str::random(12);
    }

    private function sanitizeHeader(?string $value, int $maxLength): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : Str::limit($trimmed, $maxLength, '');
    }
}
