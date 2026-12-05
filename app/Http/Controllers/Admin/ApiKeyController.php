<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiKeyController extends Controller
{
    /**
     * Display all managed API keys.
     */
    public function index(): View
    {
        return view('admin.api-keys', [
            'keys' => ApiKey::query()->latest('id')->get(),
            'legacyKey' => (string) config('snapshot.api_key', ''),
        ]);
    }

    /**
     * Create a new API key and show its plaintext value once.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $generated = ApiKey::generate();

        ApiKey::create([
            'name' => $validated['name'],
            'key_prefix' => $generated['prefix'],
            'key_hash' => $generated['hash'],
            'enabled' => true,
        ]);

        return redirect()
            ->route('admin.api-keys.index')
            ->with('new_key', $generated['plain']);
    }

    /**
     * Enable or disable an API key.
     */
    public function update(Request $request, ApiKey $apiKey): RedirectResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $apiKey->update(['enabled' => (bool) $validated['enabled']]);

        return back()->with('status', 'API key "'.e($apiKey->name).'" '.($validated['enabled'] ? 'enabled.' : 'disabled.'));
    }

    /**
     * Revoke (delete) an API key.
     */
    public function destroy(ApiKey $apiKey): RedirectResponse
    {
        $name = $apiKey->name;
        $apiKey->delete();

        return back()->with('status', 'API key "'.e($name).'" has been revoked.');
    }
}
