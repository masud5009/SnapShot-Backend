@extends('layouts.admin')

@section('title', 'Settings - SnapShot Admin')
@section('page_title', 'Settings')

@push('styles')
    .settings-card {
        max-width: 560px;
        padding: 24px;
    }
    .settings-card h2 {
        margin: 0 0 16px;
        font-size: 15px;
        font-weight: 700;
    }
    .field { margin-bottom: 16px; }
    .field label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
    }
    .form-error {
        margin-top: 6px;
        font-size: 12.5px;
        color: var(--danger);
    }
    .cron-box {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid var(--border);
    }
    .cron-box h3 {
        margin: 0 0 4px;
        font-size: 13.5px;
        font-weight: 700;
    }
    .cron-box p {
        margin: 0 0 10px;
        font-size: 12.5px;
        color: var(--muted);
    }
    .cron-box code {
        display: block;
        padding: 12px 14px;
        border-radius: 8px;
        background: var(--surface-2);
        border: 1px solid var(--border);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        word-break: break-all;
        user-select: all;
        color: var(--text);
    }
@endpush

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card settings-card">
        <h2>Screenshot Retention</h2>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="retention">Delete screenshots after (days)</label>
                <input class="input" id="retention" type="number" name="retention_days" min="0" max="3650" step="1" value="{{ $retentionDays }}" required>
                <div style="margin-top:6px;font-size:12.5px;color:var(--muted)">Days are counted from the date each screenshot was uploaded. Enter 0 to keep them forever.</div>
                @error('retention_days')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="prune-interval">Cleanup runs</label>
                <select class="input" id="prune-interval" name="prune_interval_hours">
                    <option value="1" {{ $pruneInterval === 1 ? 'selected' : '' }}>Every hour</option>
                    <option value="6" {{ $pruneInterval === 6 ? 'selected' : '' }}>Every 6 hours</option>
                    <option value="12" {{ $pruneInterval === 12 ? 'selected' : '' }}>Every 12 hours</option>
                    <option value="24" {{ $pruneInterval === 24 ? 'selected' : '' }}>Once a day</option>
                </select>
                @error('prune_interval_hours')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="cron-box">
                <h3>cPanel Cron Job</h3>
                <code>* * * * * cd {{ $basePath }} && php artisan schedule:run >> /dev/null 2>&1</code>
            </div>

            <div style="margin-top:20px">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
@endsection
