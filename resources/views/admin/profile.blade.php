@extends('layouts.admin')

@section('title', 'Edit Profile - SnapShot Admin')
@section('page_title', 'Edit Profile')

@push('styles')
    .profile-card {
        max-width: 560px;
        padding: 24px;
    }
    .avatar-row {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }
    .avatar-preview {
        width: 72px;
        height: 72px;
        border-radius: 14px;
        background: var(--accent);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 28px;
        text-transform: uppercase;
        object-fit: cover;
        flex-shrink: 0;
        border: 1px solid var(--border);
    }
    .avatar-actions { flex: 1; }
    .avatar-actions label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
    }
    .field { margin-bottom: 16px; }
    .field label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--border);
    }
    input[type="file"]::file-selector-button {
        margin-right: 10px;
        padding: 6px 12px;
        border-radius: 6px;
        border: 1px solid var(--border);
        background: var(--surface-2);
        color: var(--text);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
    }
@endpush

@section('content')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card profile-card">
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="avatar-row">
                @if ($user->profile_image)
                    <img src="{{ asset($user->profile_image) }}" alt="" class="avatar-preview" id="avatarPreview">
                @else
                    <span class="avatar-preview" id="avatarPreview">{{ mb_substr($user->name ?: $user->email, 0, 1) }}</span>
                @endif
                <div class="avatar-actions">
                    <label for="image">Profile Image</label>
                    <input class="input" id="image" type="file" name="image" accept=".png,.jpg,.jpeg,.webp">
                    <div style="margin-top:6px;font-size:12px;color:var(--muted)">PNG, JPG, or WebP — max 2 MB. Optional.</div>
                    @error('image')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="field">
                <label for="name">Name</label>
                <input class="input" id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100">
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="username">Username</label>
                <input class="input" id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required maxlength="50" placeholder="e.g. masud.rana">
                <div style="margin-top:6px;font-size:12px;color:var(--muted)">Letters, numbers, dots, and underscores only.</div>
                @error('username')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Profile</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
document.getElementById('image').addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;
    const preview = document.getElementById('avatarPreview');
    const reader = new FileReader();
    reader.onload = function (e) {
        preview.outerHTML = '<img src="' + e.target.result + '" alt="" class="avatar-preview" id="avatarPreview">';
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
