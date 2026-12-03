@extends('layouts.app')

@section('title', 'SnapShot - '.$screenshot->code)

@push('styles')
    .viewer-stage {
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 18px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 280px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    }
    .viewer-stage img {
        max-width: 100%;
        max-height: 78vh;
        height: auto;
        border-radius: 6px;
        display: block;
    }
    .meta-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 14px;
        font-size: 13px;
        color: var(--muted);
    }
    .meta-items {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }
    .header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
@endpush

@section('body')
<main class="container">
    <div class="page-header">
        <h1>SnapShot</h1>
        <div class="header-actions">
            <button type="button" class="btn btn-primary js-copy-link" data-url="{{ $screenshot->shareUrl() }}">Copy Link</button>
            <a href="{{ $screenshot->rawUrl() }}" target="_blank" rel="noopener" class="btn">Raw Image</a>
            <a href="{{ $screenshot->downloadUrl() }}" class="btn">Download</a>
        </div>
    </div>

    <div class="viewer-stage">
        <img src="{{ $screenshot->rawUrl() }}" alt="Screenshot {{ $screenshot->code }}">
    </div>

    <div class="meta-bar">
        <div class="meta-items">
            <span>Code: <strong>{{ $screenshot->code }}</strong></span>
            @if ($screenshot->width && $screenshot->height)
                <span>{{ $screenshot->width }} &times; {{ $screenshot->height }}</span>
            @endif
            <span>{{ $screenshot->formattedSize() }}</span>
            <span>{{ number_format($screenshot->views_count) }} views</span>
        </div>
        <span>{{ $screenshot->created_at?->format('Y-m-d H:i') }}</span>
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
