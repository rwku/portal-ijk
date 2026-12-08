@extends('layouts.app')

@push('styles')
    .admin-shell {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .admin-header {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 30;
    }

    .admin-header-inner {
        max-width: 1140px;
        margin: 0 auto;
        padding: 13px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .admin-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 15px;
    }

    .admin-nav {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .admin-nav-link {
        padding: 7px 13px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink-secondary);
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .admin-nav-link:hover {
        background: var(--surface-hover);
        color: var(--ink);
    }

    .admin-nav-link.is-active {
        background: var(--accent-soft);
        color: var(--accent);
    }

    .admin-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .admin-content {
        flex: 1;
        width: 100%;
        max-width: 1140px;
        margin: 0 auto;
        padding: 28px 24px 56px;
    }

    .page-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .page-title {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .page-desc {
        margin: 5px 0 0;
        font-size: 13.5px;
        color: var(--ink-muted);
    }

    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow-sm);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-field.col-span-2 {
        grid-column: span 2;
    }

    .form-field label {
        font-size: 13px;
        font-weight: 600;
        color: var(--ink-secondary);
    }

    .form-control {
        width: 100%;
        padding: 10px 13px;
        border-radius: 9px;
        border: 1px solid var(--border);
        background: var(--bg-elevated);
        color: var(--ink);
        font-family: inherit;
        font-size: 14px;
        outline: none;
    }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-soft);
    }

    textarea.form-control {
        min-height: 92px;
        resize: vertical;
    }

    .field-hint {
        font-size: 12px;
        color: var(--ink-muted);
    }

    .field-error {
        font-size: 12.5px;
        color: var(--danger);
        font-weight: 500;
    }

    @media (max-width: 760px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-field.col-span-2 {
            grid-column: span 1;
        }
    }
@endpush

@section('body')
<div class="admin-shell">
    <header class="admin-header">
        <div class="admin-header-inner">
            <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                <a href="{{ route('admin.apps.index') }}" class="admin-brand">
                    <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA" width="32" height="32" style="width: 32px; height: 32px; object-fit: contain; flex-shrink: 0;">
                    <span>Admin Portal UPT-IJK</span>
                </a>

                <nav class="admin-nav" aria-label="Menu Admin Portal">
                    <a href="{{ route('admin.apps.index') }}" class="admin-nav-link {{ request()->routeIs('admin.apps.*') ? 'is-active' : '' }}">
                        Daftar Aplikasi
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                        Pengaturan Portal
                    </a>
                </nav>
            </div>

            <div class="admin-actions">
                <a href="{{ route('portal.index') }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                    Lihat Portal &nearr;
                </a>

                <button type="button" class="btn-icon" onclick="togglePortalTheme()" title="Ganti Tema Light / Dark" aria-label="Ganti Tema">
                    <span class="theme-icon-sun" aria-hidden="true">☀</span>
                    <span class="theme-icon-moon" aria-hidden="true">☾</span>
                </button>

                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="admin-content">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @yield('admin_content')
    </main>
</div>
@endsection
