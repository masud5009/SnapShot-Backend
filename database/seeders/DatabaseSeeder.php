<?php

namespace Database\Seeders;

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = trim((string) config('snapshot.admin_email', ''));
        $password = (string) config('snapshot.admin_password', '');

        if ($email === '' || $password === '') {
            $this->command?->warn('Skipped admin seeding: set SNAPSHOT_ADMIN_EMAIL and SNAPSHOT_ADMIN_PASSWORD in .env.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin',
                'password' => $password,
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        // Give a fresh install a ready-to-use upload key when no shared key
        // is configured. The plaintext is shown once in the console output.
        if (ApiKey::count() === 0 && trim((string) config('snapshot.api_key', '')) === '') {
            $generated = ApiKey::generate();

            ApiKey::create([
                'name' => 'Default',
                'key_prefix' => $generated['prefix'],
                'key_hash' => $generated['hash'],
                'enabled' => true,
            ]);

            $this->command?->newLine();
            $this->command?->warn('==============================================');
            $this->command?->warn(' Your upload API key (shown only this once):');
            $this->command?->warn(" {$generated['plain']}");
            $this->command?->warn(' Copy it now — your desktop app needs it as the X-SnapShot-Key header.');
            $this->command?->warn('==============================================');
        }
    }
}
