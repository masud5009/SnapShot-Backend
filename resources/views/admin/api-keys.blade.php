@extends('layouts.admin')

@section('title', 'API Keys - SnapShot Admin')
@section('page_title', 'API Keys')

@push('styles')
    .keys-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 18px;
        align-items: start;
    }
    .new-key-card {
        padding: 20px;
    }
    .new-key-card h2 {
        margin: 0 0 4px;
        font-size: 15px;
        font-weight: 700;
    }
    .new-key-card .field { margin: 14px 0 0; }
    .new-key-card label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
    }
    .table-wrap { overflow-x: auto; }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    th, td {
        padding: 12px 16px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }
    th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
        background: var(--surface-2);
        white-space: nowrap;
    }
    tr:last-child td { border-bottom: none; }
    .mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        color: var(--muted);
    }
    .badge-on {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(22, 163, 74, 0.1);
        color: var(--success);
    }
    .badge-off {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(100, 116, 139, 0.12);
        color: var(--muted);
    }
    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: var(--muted);
    }
    .key-reveal {
        padding: 14px 16px;
        margin-bottom: 18px;
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        border-radius: 10px;
    }
    .key-reveal code {
        display: block;
        margin: 8px 0 0;
        padding: 10px 12px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid var(--border);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 13px;
        word-break: break-all;
        user-select: all;
    }
    .legacy-note {
        font-size: 12.5px;
        color: var(--muted);
    }
    .row-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        justify-content: flex-end;
    }
    @media (max-width: 900px) {
        .keys-layout { grid-template-columns: 1fr; }
    }
@endpush

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if (session('new_key'))
        <div class="key-reveal" id="newKeyBox">
            <strong>Copy your new API key now — it will not be shown again.</strong>
            <code>{{ session('new_key') }}</code>
        </div>
    @endif

    <div class="keys-layout">
        <div class="card">
            @if ($keys->isEmpty())
                <div class="empty-state">No API keys yet.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Key</th>
                                <th>Status</th>
                                <th>Last Used</th>
                                <th>Created</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($keys as $key)
                                <tr>
                                    <td style="font-weight:600">{{ $key->name }}</td>
                                    <td class="mono">{{ $key->key_prefix }}…</td>
                                    <td>
                                        @if ($key->enabled)
                                            <span class="badge-on">Active</span>
                                        @else
                                            <span class="badge-off">Disabled</span>
                                        @endif
                                    </td>
                                    <td class="mono">{{ $key->last_used_at?->format('Y-m-d H:i') ?? 'Never' }}</td>
                                    <td class="mono">{{ $key->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="row-actions">
                                            <form method="POST" action="{{ route('admin.api-keys.update', $key) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="enabled" value="{{ $key->enabled ? '0' : '1' }}">
                                                <button type="submit" class="btn btn-sm">{{ $key->enabled ? 'Disable' : 'Enable' }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.api-keys.destroy', $key) }}" onsubmit="return confirm('Revoke API key &quot;{{ $key->name }}&quot;? Devices using it will stop uploading.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Revoke</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card new-key-card">
            <h2>New API Key</h2>
            <p class="legacy-note">Generate a key per device. Send it as the <span class="mono">X-SnapShot-Key</span> header on uploads. Keys are stored hashed and shown only once.</p>
            <form method="POST" action="{{ route('admin.api-keys.store') }}">
                @csrf
                <div class="field">
                    <label for="k-name">Key Name</label>
                    <input class="input" id="k-name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Office PC" required maxlength="100">
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Generate Key</button>
            </form>
            @if ($legacyKey !== '')
                <p class="legacy-note" style="margin-top:18px;padding-top:14px;border-top:1px solid var(--border)">
                    The shared key from <span class="mono">.env</span> (<span class="mono">SNAPSHOT_API_KEY</span>) also remains valid. Leave it empty in production to allow only managed keys.
                </p>
            @endif
        </div>
    </div>
@endsection
