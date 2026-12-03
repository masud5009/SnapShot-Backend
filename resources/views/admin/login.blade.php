@extends('layouts.app')

@section('title', 'Admin Login - SnapShot')

@push('styles')
    .auth-wrap {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .auth-card {
        width: 100%;
        max-width: 400px;
        padding: 28px;
    }
    .auth-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    .auth-heading h1 {
        margin: 0;
        font-size: 22px;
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
    .remember {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        color: var(--muted);
        cursor: pointer;
    }
    .w-full { width: 100%; }
@endpush

@section('body')
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="auth-heading">
            <span class="brand-mark" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/>
                    <path d="M12 9v6M9 12h6"/>
                </svg>
            </span>
            <h1>Admin Login</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input class="input" id="password" type="password" name="password" required autocomplete="current-password">
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                <span>Keep me signed in</span>
            </label>

            <button type="submit" class="btn btn-primary w-full">Sign In</button>
        </form>
    </div>
</div>
@endsection
