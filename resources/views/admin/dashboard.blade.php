@extends('layouts.admin')

@section('title', 'Dashboard - SnapShot Admin')
@section('page_title', 'Dashboard')

@push('styles')
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }
    .stat-card {
        padding: 18px 20px;
    }
    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }
    .stat-label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--muted);
        font-weight: 600;
    }
    .stat-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: rgba(138, 95, 213, 0.1);
        color: var(--accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .stat-icon svg { width: 17px; height: 17px; }
    .stat-value {
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }
    .card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
    }
    .card-head h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
    }
    .table-wrap { overflow-x: auto; }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    th, td {
        padding: 12px 20px;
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
        width: 88px;
        height: 54px;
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
        white-space: nowrap;
    }
    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: var(--muted);
    }
    .chart {
        display: flex;
        align-items: stretch;
        gap: 8px;
        padding: 18px 20px;
        overflow-x: auto;
    }
    .chart-col {
        flex: 1;
        min-width: 28px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        height: 170px;
    }
    .chart-count {
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
    }
    .chart-bar {
        width: 100%;
        max-width: 34px;
        border-radius: 5px 5px 2px 2px;
        background: rgba(138, 95, 213, 0.7);
        transition: background 0.15s ease;
    }
    .chart-col:hover .chart-bar { background: var(--accent); }
    .chart-label {
        font-size: 10.5px;
        color: var(--muted);
        white-space: nowrap;
    }
@endpush

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <section class="stats-grid">
        <div class="card stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Images</span>
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-4.35-4.35a1 1 0 0 0-1.42 0L5 21"/></svg>
                </span>
            </div>
            <div class="stat-value">{{ number_format($totalCount) }}</div>
        </div>

        <div class="card stat-card">
            <div class="stat-top">
                <span class="stat-label">Storage Used</span>
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
                </span>
            </div>
            <div class="stat-value">{{ $totalSize }}</div>
        </div>

        <div class="card stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Views</span>
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
            </div>
            <div class="stat-value">{{ number_format($totalViews) }}</div>
        </div>

        <div class="card stat-card">
            <div class="stat-top">
                <span class="stat-label">Last 7 Days</span>
                <span class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>
                </span>
            </div>
            <div class="stat-value">{{ number_format($weekCount) }}</div>
        </div>
    </section>

    <div class="card" style="margin-bottom: 22px;">
        <div class="card-head">
            <h2>Uploads - Last 14 Days</h2>
        </div>
        <div class="chart">
            @foreach ($activity as $day)
                <div class="chart-col" title="{{ $day['label'] }}: {{ number_format($day['count']) }} uploads">
                    <span class="chart-count">{{ $day['count'] > 0 ? number_format($day['count']) : '' }}</span>
                    <div class="chart-bar" style="height: {{ max(4, round($day['count'] / max($activity->max('count'), 1) * 120)) }}px;"></div>
                    <span class="chart-label">{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Recent Uploads</h2>
            <a href="{{ route('admin.screenshots.index') }}" class="btn btn-sm">View All</a>
        </div>

        @if ($recent->isEmpty())
            <div class="empty-state">No uploads yet.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Code</th>
                            <th>Size</th>
                            <th>Views</th>
                            <th>Uploaded</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recent as $shot)
                            <tr>
                                <td>
                                    <a href="{{ $shot->shareUrl() }}" target="_blank" rel="noopener">
                                        <img src="{{ $shot->rawUrl() }}" alt="{{ $shot->code }}" class="thumb" loading="lazy">
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ $shot->shareUrl() }}" target="_blank" rel="noopener" class="code-badge">{{ $shot->code }}</a>
                                </td>
                                <td>{{ $shot->formattedSize() }}</td>
                                <td>{{ number_format($shot->views_count) }}</td>
                                <td class="mono">{{ $shot->created_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
