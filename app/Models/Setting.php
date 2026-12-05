<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'value',
])]
class Setting extends Model
{
    /**
     * The primary key column.
     */
    protected $primaryKey = 'key';

    /**
     * The "type" of the primary key.
     */
    protected $keyType = 'string';

    /**
     * Indicates if the IDs are auto-incrementing.
     */
    public $incrementing = false;

    /**
     * Read a setting, falling back when absent.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $row = static::query()->find($key);

        return $row === null ? $default : $row->value;
    }

    /**
     * Write a setting.
     */
    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Configured prune frequency in hours (1 = hourly, 6/12/24).
     */
    public static function pruneIntervalHours(): int
    {
        $value = (int) static::get('prune_interval_hours', '1');

        return max(1, min(24, $value === 0 ? 1 : $value));
    }

    /**
     * Configured screenshot retention in days (0 = keep forever).
     */
    public static function retentionDays(): int
    {
        $value = static::get('retention_days');

        if ($value === null || $value === '') {
            return max(0, (int) config('snapshot.retention_days', 0));
        }

        return max(0, min(3650, (int) $value));
    }
}
