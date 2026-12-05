<?php

namespace App\Console\Commands;

use App\Models\Screenshot;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class PruneExpiredScreenshots extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'screenshots:prune-expired {--chunk=500 : Number of screenshots deleted per batch}';

    /**
     * The console command description.
     */
    protected $description = 'Delete expired screenshots (files and database records) in memory-safe chunks';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $disk = (string) config('snapshot.disk', 'local');
        $chunkSize = max(1, (int) $this->option('chunk'));
        $totalDeleted = 0;

        $this->info('Pruning expired screenshots (chunks of '.$chunkSize.')...');

        while (true) {
            // Chunked by primary key so memory stays flat no matter how
            // many millions of rows are expired.
            $expired = Screenshot::query()
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->orderBy('id')
                ->limit($chunkSize)
                ->get(['id', 'disk_path']);

            if ($expired->isEmpty()) {
                break;
            }

            foreach ($expired as $screenshot) {
                try {
                    Storage::disk($disk)->delete($screenshot->disk_path);
                } catch (Throwable $e) {
                    $this->warn("Could not delete file for screenshot #{$screenshot->id}: {$e->getMessage()}");
                }
            }

            Screenshot::whereIn('id', $expired->pluck('id'))->delete();

            $totalDeleted += $expired->count();
            $this->line('  deleted '.$totalDeleted.' so far...');

            if ($expired->count() < $chunkSize) {
                break;
            }

            // Give the database and disk breathing room between chunks.
            usleep(200000);
        }

        $this->info($totalDeleted === 0
            ? 'No expired screenshots to prune.'
            : "Pruned {$totalDeleted} expired screenshot(s) in total.");

        return self::SUCCESS;
    }
}
