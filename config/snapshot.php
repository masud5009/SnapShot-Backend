<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Optional Shared Upload Key
    |--------------------------------------------------------------------------
    |
    | If set, incoming desktop uploads must include a matching X-SnapShot-Key
    | header. Leave empty to accept uploads without a shared key (protected
    | by per-client rate limiting).
    |
    */
    'api_key' => env('SNAPSHOT_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Admin Seeder Credentials
    |--------------------------------------------------------------------------
    |
    | Read from .env when running DatabaseSeeder so credentials are never
    | committed to source control.
    |
    */
    'admin_email' => env('SNAPSHOT_ADMIN_EMAIL', ''),
    'admin_password' => env('SNAPSHOT_ADMIN_PASSWORD', ''),

    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Files are stored on the configured Laravel disk and streamed through
    | application routes so cPanel deployments never require symlinks.
    |
    */
    'disk' => env('SNAPSHOT_DISK', 'local'),
    'directory' => 'snapshots',

    /*
    |--------------------------------------------------------------------------
    | Cleanup Frequency
    |--------------------------------------------------------------------------
    | How often the expired-screenshot pruner runs, in hours (1 = hourly).
    | Files may linger on disk up to this interval after their expiry date.
    |--------------------------------------------------------------------------
    */
    'prune_interval_hours' => 1,

    /*
    |--------------------------------------------------------------------------
    | Limits & Admin Pagination
    |--------------------------------------------------------------------------
    */
    'max_upload_kb' => (int) env('SNAPSHOT_MAX_UPLOAD_KB', 20480),
    'per_page' => (int) env('SNAPSHOT_ADMIN_PER_PAGE', 20),
];
