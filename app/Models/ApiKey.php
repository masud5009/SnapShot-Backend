<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'key_prefix',
    'key_hash',
    'enabled',
    'last_used_at',
])]
class ApiKey extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    /**
     * Generate a new plaintext API key with its hash and prefix (not persisted).
     *
     * @return array{plain: string, prefix: string, hash: string}
     */
    public static function generate(): array
    {
        $plain = 'snap_'.bin2hex(random_bytes(20));

        return [
            'plain' => $plain,
            'prefix' => substr($plain, 0, 10),
            'hash' => hash('sha256', $plain),
        ];
    }

    /**
     * Find an enabled key matching the provided plaintext key, if any.
     */
    public static function match(string $plain): ?self
    {
        if ($plain === '') {
            return null;
        }

        $candidate = static::query()
            ->where('key_prefix', substr($plain, 0, 10))
            ->where('enabled', true)
            ->get();

        return $candidate->first(
            fn (self $key) => hash_equals($key->key_hash, hash('sha256', $plain))
        );
    }
}
