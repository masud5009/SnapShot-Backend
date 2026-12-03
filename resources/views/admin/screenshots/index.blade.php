@extends('layouts.app')

@section('title', 'Screenshots - SnapShot Admin')

@push('styles')
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }
    .stat-card {
        padding: 16px 18px;
    }
    .stat-label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--muted);
        margin-bottom: 6px;
    }
    .stat-value {
        font-size: 22px;
        font-weight: 700;
    }
    .toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .toolbar .search-input { max-width: 340px; }
    .table-wrap { overflow-x: auto; }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    th, td {
        padding: 12px 14px;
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
    tr:hover td { background: var(--surface-2); }
    .thumb {
        width: 96px;
        height: 58px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--border);
        background: var(--surface-2);
        display: block;
    }
    .code-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        background: rgba(138, 95, 213, 0.12);
        color: #6d3fc0;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        font-weight: 600;
    }
    .mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        color: var(--muted);
    }
    .actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .empty-state {
        padding: 48px 20px;
        text-align: center;
        color: var(--muted);
    }
    .pagination-wrap {
        padding: 14px 18px;
        border-top: 1px solid var(--border);
        background: var(--surface);
    }
@endpush

@section('body')
<header class="topbar">
    <a href="{{ route('admin.screenshots.index') }}" class="brand">
        <span class="brand-mark" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/>
                <path d="M12 9v6M9 12h6"/>
            </svg>
        </span>
        <span>SnapShot Admin</span>
    </a>

    <div class="actions">
        <span class="mono">{{ auth()->user()->email }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm">Logout</button>
        </form>
    </div>
</header>

<main class="container">
    <div class="page-header">
        <h1>Screenshots</h1>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <section class="stats-grid">
        <div class="card stat-card">
            <div class="stat-label">Total Images</div>
            <div class="stat-value">{{ number_format($totalCount) }}</div>
        </div>
        <div class="card stat-card">
            <div class="stat-label">Storage Used</div>
            <div class="stat-value">{{ $totalSize }}</div>
        </div>
        <div class="card stat-card">
            <div class="stat-label">Total Views</div>
            <div class="stat-value">{{ number_format($totalViews) }}</div>
        </div>
    </section>

    <form method="GET" action="{{ route('admin.screenshots.index') }}" class="toolbar">
        <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Search by code, client ID, IP, or filename"
            class="input search-input"
        >
        <button type="submit" class="btn btn-primary">Search</button>
        @if ($search !== '')
            <a href="{{ route('admin.screenshots.index') }}" class="btn">Clear</a>
        @endif
    </form>

    <div class="card">
        @if ($screenshots->isEmpty())
            <div class="empty-state">No screenshots found.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Code</th>
                            <th>Dimensions</th>
                            <th>Size</th>
                            <th>Client / IP</th>
                            <th>Views</th>
                            <th>Uploaded</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($screenshots as $shot)
                            <tr>
                                <td>
                                    <a href="{{ $shot->shareUrl() }}" target="_blank" rel="noopener">
                                        <img src="{{ $shot->rawUrl() }}" alt="{{ $shot->code }}" class="thumb" loading="lazy">
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ $shot->shareUrl() }}" target="_blank" rel="noopener" class="code-badge">{{ $shot->code }}</a>
                                </td>
                                <td>
                                    @if ($shot->width && $shot->height)
                                        {{ $shot->width }} &times; {{ $shot->height }}
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td>{{ $shot->formattedSize() }}</td>
                                <td>
                                    <div class="mono">{{ $shot->client_id ? \Illuminate\Support\Str::limit($shot->client_id, 14, '...') : '—' }}</div>
                                    <div class="mono">{{ $shot->ip_address ?: '—' }}</div>
                                </td>
                                <td>{{ number_format($shot->views_count) }}</td>
                                <td class="mono">{{ $shot->created_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ $shot->shareUrl() }}" target="_blank" rel="noopener" class="btn btn-sm">Open</a>
                                        <button type="button" class="btn btn-sm js-copy-link" data-url="{{ $shot->shareUrl() }}">Copy Link</button>
                                        <a href="{{ $shot->downloadUrl() }}" class="btn btn-sm">Download</a>
                                        <form method="POST" action="{{ route('admin.screenshots.destroy', $shot) }}" onsubmit="return confirm('Delete screenshot {{ $shot->code }} permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($screenshots->hasPages())
                <div class="pagination-wrap">
                    {{ $screenshots->links() }}
                </div>
            @endif
        @endif
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('click', function (event) {
    const button = event.target.closest('.js-copy-link');
    if (!button) return;
    const url = button.getAttribute('data-url');
    if (!url || !navigator.clipboard) return;
    navigator.clipboard.writeText(url).then(function () {
        const original = button.textContent;
        button.textContent = 'Copied';
        setTimeout(function () { button.textContent = original; }, 1400);
    });
});
</script>
@endpush
