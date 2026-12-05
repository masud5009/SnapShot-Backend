@extends('layouts.app')

@push('styles')
    .shell {
        display: flex;
        min-height: 100vh;
    }
    .sidebar {
        width: 250px;
        flex-shrink: 0;
        background: var(--surface);
        border-right: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        position: sticky;
        top: 0;
        height: 100vh;
        z-index: 40;
    }
    .side-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--border);
        font-weight: 700;
        font-size: 15px;
    }
    .side-nav {
        flex: 1;
        padding: 14px 12px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        overflow-y: auto;
    }
    .side-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--muted);
        transition: background 0.15s ease, color 0.15s ease;
    }
    .side-link svg { width: 18px; height: 18px; flex-shrink: 0; }
    .side-link:hover { background: var(--surface-2); color: var(--text); }
    .side-link.active {
        background: rgba(138, 95, 213, 0.1);
        color: var(--accent);
    }
    .side-footer {
        padding: 12px;
        border-top: 1px solid var(--border);
    }
    .user-box {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px;
        border-radius: 8px;
        background: var(--surface-2);
    }
    .avatar {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--accent);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        flex-shrink: 0;
    }
    .avatar-img {
        object-fit: cover;
    }
    .user-meta { flex: 1; min-width: 0; }
    .user-role {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
    }
    .user-email {
        font-size: 12.5px;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .logout-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid transparent;
        background: transparent;
        color: var(--muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .logout-btn:hover {
        background: rgba(220, 38, 38, 0.08);
        color: var(--danger);
    }
    .logout-btn svg { width: 17px; height: 17px; }
    .main {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }
    .main-topbar {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px 28px;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
        position: sticky;
        top: 0;
        z-index: 30;
    }
    .page-title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .content {
        flex: 1;
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
        padding: 28px;
    }
    .menu-btn {
        display: none;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text);
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }
    .backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 35;
    }
    @media (max-width: 900px) {
        .menu-btn { display: inline-flex; }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            transform: translateX(-100%);
            transition: transform 0.2s ease;
        }
        .shell.sidebar-open .sidebar { transform: translateX(0); }
        .shell.sidebar-open .backdrop { display: block; }
        .main-topbar { padding: 14px 18px; }
        .content { padding: 20px 18px 36px; }
    }
@endpush

@section('body')
<div class="shell" id="shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="side-brand">
            <span class="brand-mark" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/>
                    <path d="M12 9v6M9 12h6"/>
                </svg>
            </span>
            <span>SnapShot</span>
        </a>

        <nav class="side-nav">
            <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.screenshots.index') }}" class="side-link {{ request()->routeIs('admin.screenshots.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-4.35-4.35a1 1 0 0 0-1.42 0L5 21"/></svg>
                <span>Screenshots</span>
            </a>
            <a href="{{ route('admin.api-keys.index') }}" class="side-link {{ request()->routeIs('admin.api-keys.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15.5 7.5 2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L18.9 3.9a1 1 0 0 0-1.4 0l-2.1 2.1a1 1 0 0 0 0 1.4l.1.1Z"/><path d="m14.1 8.9-11 11a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l11-11"/><path d="M8 12l2 2"/></svg>
                <span>API Keys</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="side-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2Z"/><circle cx="12" cy="12" r="3"/></svg>
                <span>Settings</span>
            </a>
            <a href="{{ route('admin.password.edit') }}" class="side-link {{ request()->routeIs('admin.password.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>Change Password</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="side-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 21c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>
                <span>Edit Profile</span>
            </a>
        </nav>

        <div class="side-footer">
            <div class="user-box">
                @if (auth()->user()->profile_image)
                    <img src="{{ asset(auth()->user()->profile_image) }}" alt="" class="avatar avatar-img">
                @else
                    <span class="avatar">{{ mb_substr(auth()->user()->name ?: auth()->user()->email, 0, 1) }}</span>
                @endif
                <div class="user-meta">
                    <div class="user-role">{{ auth()->user()->name ?: 'Administrator' }}</div>
                    <div class="user-email" title="{{ auth()->user()->email }}">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn" title="Logout" aria-label="Logout">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="backdrop" id="backdrop"></div>

    <div class="main">
        <header class="main-topbar">
            <button type="button" class="menu-btn" id="menuBtn" aria-label="Toggle menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
            <h1 class="page-title">@yield('page_title')</h1>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const shell = document.getElementById('shell');
    const backdrop = document.getElementById('backdrop');

    document.getElementById('menuBtn').addEventListener('click', function () {
        shell.classList.add('sidebar-open');
    });

    backdrop.addEventListener('click', function () {
        shell.classList.remove('sidebar-open');
    });
})();
</script>
@endpush
