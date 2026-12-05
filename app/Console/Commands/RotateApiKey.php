<?php

namespace App\Console\Commands;

use App\Models\ApiKey;
use Illuminate\Console\Command;

class RotateApiKey extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'screenshots:key-rotate';

    /**
     * The console command description.
     */
    protected $description = 'Replace the upload API key with a new one (shown once)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        ApiKey::query()->update(['enabled' => false]);

        $generated = ApiKey::generate();

        ApiKey::create([
            'name' => 'Key '.now()->format('Y-m-d H:i'),
            'key_prefix' => $generated['prefix'],
            'key_hash' => $generated['hash'],
            'enabled' => true,
        ]);

        $this->info('Old keys disabled. Your new upload API key (shown only this once):');
        $this->line(' '.$generated['plain']);
        $this->info('Use it as the X-SnapShot-Key header in the desktop app.');

        return self::SUCCESS;
    }
}
