@extends('layouts.app')

@section('title', 'Masuk Admin Portal — ' . $setting->site_title)

@push('styles')
    .login-shell {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .login-top {
        width: 100%;
        max-width: 420px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 28px;
        box-shadow: var(--shadow-md);
    }

    .login-title {
        margin: 0 0 6px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .login-sub {
        margin: 0 0 22px;
        font-size: 13.5px;
        color: var(--ink-muted);
    }

    .field {
        margin-bottom: 16px;
    }

    .field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--ink-secondary);
    }

    .field input[type="email"],
    .field input[type="password"] {
        width: 100%;
        height: 44px;
        padding: 0 13px;
        border-radius: 9px;
        border: 1px solid var(--border);
        background: var(--bg-elevated);
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
        outline: none;
    }

    .field input:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-soft);
    }

    .field-error {
        margin-top: 6px;
        font-size: 12.5px;
        color: var(--danger);
    }

    .remember-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        color: var(--ink-secondary);
    }
@endpush

@section('body')
<div class="login-shell">
    <div class="login-top">
        <a href="{{ route('portal.index') }}" class="btn btn-secondary">
            <span>&larr;</span>
            <span>Kembali ke Portal</span>
        </a>

        <button type="button" class="btn-icon" onclick="togglePortalTheme()" title="Ganti Tema Light / Dark" aria-label="Ganti Tema">
            <span class="theme-icon-sun" aria-hidden="true">☀</span>
            <span class="theme-icon-moon" aria-hidden="true">☾</span>
        </button>
    </div>

    <div class="login-card">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
            <img src="{{ $setting->display_logo_url }}" alt="Logo UNSADA" width="44" height="44" style="width: 44px; height: 44px; object-fit: contain; flex-shrink: 0;">
            <div>
                <h1 class="login-title" style="margin-bottom: 2px;">Kelola Portal UPT-IJK</h1>
                <div style="font-size: 12px; font-weight: 600; color: var(--ink-muted);">Universitas Darma Persada</div>
            </div>
        </div>
        <p class="login-sub">Masuk untuk menambah link proyek tim KP, mengganti ikon/banner, dan mengatur tampilan portal.</p>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="field">
                <label for="email">Email Administrator</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@ijk.unsada.ac.id">
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" required placeholder="••••••••">
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <label class="remember-row">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 44px;">
                Masuk ke Panel Admin
            </button>
        </form>
    </div>
</div>
@endsection
