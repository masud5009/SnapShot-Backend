@extends('layouts.admin')

@section('title', 'Screenshots - SnapShot Admin')
@section('page_title', 'Screenshots')

@push('styles')
    .filters {
        padding: 16px 18px;
        margin-bottom: 18px;
    }
    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1.4fr 1fr 1fr 1.2fr;
        gap: 12px;
    }
    .filter-grid .field { margin: 0; }
    .filter-grid label {
        display: block;
        margin-bottom: 5px;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--muted);
    }
    .filter-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 14px;
    }
    .input,
    .select {
        height: 38px;
    }
    .select {
        width: 100%;
        padding: 0 10px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: var(--text);
        font-size: 14px;
        outline: none;
    }
    .select:focus { border-color: var(--accent); }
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
    .row-actions {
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

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.screenshots.index') }}" class="card filters">
        <div class="filter-grid">
            <div class="field">
                <label for="f-q">Search</label>
                <input class="input" id="f-q" type="search" name="q" value="{{ $search }}" placeholder="Code, client ID, or filename">
            </div>
            <div class="field">
                <label for="f-ip">IP Address</label>
                <select class="select" id="f-ip" name="ip">
                    <option value="">All IPs</option>
                    @foreach ($storedIps as $storedIp)
                        <option value="{{ $storedIp }}" {{ $ip === $storedIp ? 'selected' : '' }}>{{ $storedIp }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="f-from">Date From</label>
                <input class="input" id="f-from" type="date" name="date_from" value="{{ $dateFrom }}">
            </div>
            <div class="field">
                <label for="f-to">Date To</label>
                <input class="input" id="f-to" type="date" name="date_to" value="{{ $dateTo }}">
            </div>
            <div class="field">
                <label for="f-sort">Sort By</label>
                <select class="select" id="f-sort" name="sort">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                    <option value="views" {{ $sort === 'views' ? 'selected' : '' }}>Most Viewed</option>
                    <option value="size" {{ $sort === 'size' ? 'selected' : '' }}>Largest Size</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <a href="{{ route('admin.screenshots.index') }}" class="btn">Clear</a>
            <button type="submit" class="btn btn-primary">Apply Filters</button>
        </div>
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
                                    <div class="row-actions">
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
