@extends('layouts.admin')

@section('title', 'Change Password - SnapShot Admin')
@section('page_title', 'Change Password')

@push('styles')
    .password-card {
        max-width: 480px;
        padding: 24px;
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
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--border);
    }
@endpush

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card password-card">
        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="current_password">Current Password</label>
                <input class="input" id="current_password" type="password" name="current_password" required autocomplete="current-password">
                @error('current_password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">New Password</label>
                <input class="input" id="password" type="password" name="password" required autocomplete="new-password">
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm New Password</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Password</button>
            </div>
        </form>
    </div>
@endsection
