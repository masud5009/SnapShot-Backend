<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'code',
    'disk_path',
    'original_name',
    'mime_type',
    'file_size',
    'width',
    'height',
    'client_id',
    'ip_address',
    'user_agent',
    'views_count',
    'expires_at',
])]
class Screenshot extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'views_count' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Whether the screenshot has an expiry that has passed.
     */
    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function shareUrl(): string
    {
        return route('share.show', ['code' => $this->code]);
    }

    public function rawUrl(): string
    {
        return route('share.raw', ['code' => $this->code]);
    }

    public function downloadUrl(): string
    {
        return route('share.raw', ['code' => $this->code, 'download' => 1]);
    }

    public function formattedSize(): string
    {
        return self::formatBytes($this->file_size);
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1).' KB';
        }
        if ($bytes < 1073741824) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        return number_format($bytes / 1073741824, 2).' GB';
    }
}
