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
    .bulk-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
        display: none;
    }
    .bulk-bar.visible { display: flex; }
    .bulk-count { font-size: 13px; font-weight: 600; flex: 1; }
    .cell-check { width: 36px; text-align: center !important; }
    .badge-expired {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        background: rgba(220, 38, 38, 0.1);
        color: var(--danger);
    }
    .badge-expires {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background: rgba(138, 95, 213, 0.1);
        color: var(--accent);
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
                <input class="input" id="f-q" type="search" name="q" value="{{ $q }}" placeholder="Code, client ID, or filename">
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
                <input class="input" id="f-from" type="date" name="date_from" value="{{ $date_from }}">
            </div>
            <div class="field">
                <label for="f-to">Date To</label>
                <input class="input" id="f-to" type="date" name="date_to" value="{{ $date_to }}">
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
            <button type="submit" formaction="{{ route('admin.screenshots.export') }}" class="btn">Export CSV</button>
            <button type="submit" class="btn btn-primary">Apply Filters</button>
        </div>
    </form>

    <div class="card">
        @if ($screenshots->isEmpty())
            <div class="empty-state">No screenshots found.</div>
        @else
            <div class="bulk-bar" id="bulkBar">
                <span class="bulk-count" id="bulkCount"></span>
                <button type="submit" form="bulk-form" id="bulkDeleteBtn" class="btn btn-sm btn-danger">Delete Selected</button>
            </div>
            <form id="bulk-form" method="POST" action="{{ route('admin.screenshots.bulkDestroy') }}">
                @csrf
                @method('DELETE')
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th class="cell-check"><input type="checkbox" id="checkAll" aria-label="Select all"></th>
                            <th>Preview</th>
                            <th>Code</th>
                            <th>Dimensions</th>
                            <th>Size</th>
                            <th>Client / IP</th>
                            <th>Views</th>
                            <th>Uploaded</th>
                            <th>Expires</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($screenshots as $shot)
                            <tr>
                                <td class="cell-check"><input type="checkbox" name="ids[]" value="{{ $shot->id }}" class="row-check" aria-label="Select {{ $shot->code }}"></td>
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
                                    @if ($shot->expires_at)
                                        <span class="mono">{{ $shot->expires_at->format('Y-m-d') }}</span>
                                        @if ($shot->isExpired())
                                            <span class="badge-expired">Expired</span>
                                        @else
                                            <span class="badge-expires">Auto</span>
                                        @endif
                                    @else
                                        <span class="mono">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ $shot->shareUrl() }}" target="_blank" rel="noopener" class="btn btn-sm">Open</a>
                                        <button type="button" class="btn btn-sm js-copy-link" data-url="{{ $shot->shareUrl() }}">Copy Link</button>
                                        <a href="{{ $shot->downloadUrl() }}" class="btn btn-sm">Download</a>
                                        <button type="button" class="btn btn-sm btn-danger js-delete-row"
                                                data-code="{{ $shot->code }}"
                                                data-url="{{ route('admin.screenshots.destroy', $shot) }}"
                                                data-token="{{ csrf_token() }}">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </form>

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
    const copyButton = event.target.closest('.js-copy-link');
    if (copyButton) {
        const url = copyButton.getAttribute('data-url');
        if (url && navigator.clipboard) {
            navigator.clipboard.writeText(url).then(function () {
                const original = copyButton.textContent;
                copyButton.textContent = 'Copied';
                setTimeout(function () { copyButton.textContent = original; }, 1400);
            });
        }
        return;
    }

    const deleteButton = event.target.closest('.js-delete-row');
    if (deleteButton) {
        const code = deleteButton.getAttribute('data-code');
        if (!confirm('Delete screenshot ' + code + ' permanently?')) return;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteButton.getAttribute('data-url');
        form.innerHTML = '<input type="hidden" name="_token" value="' + deleteButton.getAttribute('data-token') + '">' +
                         '<input type="hidden" name="_method" value="DELETE">';
        document.body.appendChild(form);
        form.submit();
    }
});

(function () {
    const bar = document.getElementById('bulkBar');
    const count = document.getElementById('bulkCount');
    const bulkButton = document.getElementById('bulkDeleteBtn');
    const checkAll = document.getElementById('checkAll');
    if (!bar || !checkAll) return;

    function refresh() {
        const checked = document.querySelectorAll('.row-check:checked');
        bar.classList.toggle('visible', checked.length > 0);
        count.textContent = checked.length + ' selected';
        bulkButton.setAttribute('value', checked.length > 0 ? checked.length + ' item(s)' : '');
        checkAll.checked = checked.length > 0 && checked.length === document.querySelectorAll('.row-check').length;
        if (!checkAll.checked && checked.length > 0) checkAll.indeterminate = true; else checkAll.indeterminate = false;
    }

    checkAll.addEventListener('change', function () {
        document.querySelectorAll('.row-check').forEach(function (box) {
            box.checked = checkAll.checked;
        });
        refresh();
    });

    document.addEventListener('change', function (event) {
        if (event.target.classList && event.target.classList.contains('row-check')) refresh();
    });

    bulkButton.addEventListener('click', function (event) {
        const checked = document.querySelectorAll('.row-check:checked');
        if (checked.length === 0) {
            event.preventDefault();
            return;
        }
        if (!confirm('Delete ' + checked.length + ' screenshot(s) permanently?')) {
            event.preventDefault();
        }
    });
})();
</script>
@endpush
