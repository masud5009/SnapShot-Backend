<?php

use App\Models\Screenshot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('upload endpoint stores screenshot and returns share url', function () {
    Storage::fake('local');

    $file = UploadedFile::fake()->image('screenshot.png', 120, 80);

    $response = $this->withHeaders([
        'X-Client-Id' => 'client-abc-123',
        'User-Agent' => 'SnapShot/1.0.0',
    ])->postJson('/api/snapshot/upload', [
        'image' => $file,
    ]);

    $response->assertCreated()
        ->assertJsonStructure(['url']);

    $screenshot = Screenshot::firstOrFail();
    expect($screenshot->client_id)->toBe('client-abc-123');
    expect($screenshot->width)->toBe(120);
    expect($screenshot->height)->toBe(80);
    expect($response->json('url'))->toBe(route('share.show', ['code' => $screenshot->code]));

    Storage::disk('local')->assertExists($screenshot->disk_path);
});

test('upload endpoint validates image and optional api key', function () {
    Storage::fake('local');

    $this->postJson('/api/snapshot/upload', [])
        ->assertUnprocessable()
        ->assertJsonStructure(['message']);

    config()->set('snapshot.api_key', 'secret-key');

    $file = UploadedFile::fake()->image('screenshot.png', 64, 64);

    $this->postJson('/api/snapshot/upload', ['image' => $file])
        ->assertUnauthorized()
        ->assertJson(['message' => 'Invalid upload key.']);

    $this->withHeaders(['X-SnapShot-Key' => 'secret-key'])
        ->postJson('/api/snapshot/upload', ['image' => $file])
        ->assertCreated();
});

test('public share page and raw route serve image and increment views', function () {
    Storage::fake('local');

    $file = UploadedFile::fake()->image('capture.png', 100, 50);
    $upload = $this->postJson('/api/snapshot/upload', ['image' => $file])->assertCreated();

    $screenshot = Screenshot::firstOrFail();

    $this->get($upload->json('url'))
        ->assertOk()
        ->assertSee('<h1>SnapShot</h1>', false)
        ->assertSee($screenshot->code);

    expect($screenshot->fresh()->views_count)->toBe(1);

    $this->get(route('share.raw', ['code' => $screenshot->code]))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    $this->get(route('share.raw', ['code' => $screenshot->code, 'download' => 1]))
        ->assertOk()
        ->assertHeader('Content-Disposition');
});

test('only admin users can log in and access admin panel', function () {
    config()->set('snapshot.admin_email', 'admin@example.test');
    config()->set('snapshot.admin_password', 'test-admin-secret');
    $this->seed();

    $this->get('/register')->assertNotFound();
    $this->get('/admin')->assertRedirect(route('login'));

    $regularUser = User::factory()->create([
        'email' => 'user@example.test',
        'password' => 'test-user-secret',
        'is_admin' => false,
    ]);

    $this->from('/login')
        ->post('/login', [
            'email' => 'user@example.test',
            'password' => 'test-user-secret',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->actingAs($regularUser)
        ->get('/admin')
        ->assertRedirect(route('login'));

    $this->post('/login', [
        'email' => 'admin@example.test',
        'password' => 'test-admin-secret',
    ])->assertRedirect(route('admin.screenshots.index'));

    $this->assertAuthenticated();
    $this->get('/admin')->assertOk()->assertSee('<h1>Screenshots</h1>', false);
});

test('admin panel paginates screenshots and deletes files', function () {
    Storage::fake('local');
    config()->set('snapshot.admin_email', 'admin@example.test');
    config()->set('snapshot.admin_password', 'test-admin-secret');
    $this->seed();

    $admin = User::where('email', 'admin@example.test')->firstOrFail();

    foreach (range(1, 25) as $i) {
        $path = "snapshots/2026/12/CODE{$i}.png";
        Storage::disk('local')->put($path, 'png-bytes');

        Screenshot::create([
            'code' => "CODE{$i}",
            'disk_path' => $path,
            'original_name' => "shot_{$i}.png",
            'mime_type' => 'image/png',
            'file_size' => 1024 * $i,
            'width' => 800,
            'height' => 600,
            'client_id' => 'client-1',
            'ip_address' => '127.0.0.1',
            'views_count' => $i,
        ]);
    }

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('CODE25')
        ->assertDontSee('CODE1"')
        ->assertSee('?page=2');

    $this->actingAs($admin)
        ->get('/admin?page=2')
        ->assertOk()
        ->assertSee('CODE5')
        ->assertSee('CODE1');

    $target = Screenshot::where('code', 'CODE25')->firstOrFail();

    $this->actingAs($admin)
        ->delete(route('admin.screenshots.destroy', $target))
        ->assertRedirect(route('admin.screenshots.index'));

    expect(Screenshot::where('code', 'CODE25')->exists())->toBeFalse();
    Storage::disk('local')->assertMissing('snapshots/2026/12/CODE25.png');
});
