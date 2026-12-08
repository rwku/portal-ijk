@extends('admin.layout')

@section('title', 'Daftar Aplikasi — Admin Portal UPT-IJK')

@push('styles')
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .stat-card {
        padding: 16px 18px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--ink-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .stat-value {
        margin-top: 6px;
        font-size: 26px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .filter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 14px 16px;
        border-bottom: 1px solid var(--border);
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        flex: 1;
    }

    .table-wrap {
        overflow-x: auto;
    }

    table.apps-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    table.apps-table th {
        text-align: left;
        padding: 12px 16px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--ink-muted);
        border-bottom: 1px solid var(--border);
        background: var(--surface-subtle);
        white-space: nowrap;
    }

    table.apps-table td {
        padding: 13px 16px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    table.apps-table tr:last-child td {
        border-bottom: none;
    }

    .app-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 220px;
    }

    .app-thumb {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        overflow: hidden;
        flex-shrink: 0;
        border: 1px solid var(--border);
    }

    .app-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .row-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-sm {
        padding: 6px 10px;
        font-size: 12.5px;
        border-radius: 7px;
    }

    @media (max-width: 820px) {
        .stats-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
@endpush

@section('admin_content')
<div class="page-head">
    <div>
        <h1 class="page-title">Daftar Aplikasi &amp; Tautan Portal</h1>
        <p class="page-desc">Tambahkan link proyek tim KP, unggah ikon/banner, dan atur status tampil langsung ke Portal UPT-IJK.</p>
    </div>

    <a href="{{ route('admin.apps.create') }}" class="btn btn-primary">
        <span>+</span>
        <span>Tambah Aplikasi Baru</span>
    </a>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total Tautan</div>
        <div class="stat-value">{{ $stats['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Aktif</div>
        <div class="stat-value" style="color: var(--success);">{{ $stats['active'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Segera Hadir</div>
        <div class="stat-value" style="color: var(--warning);">{{ $stats['coming_soon'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Akses</div>
        <div class="stat-value">{{ $stats['clicks'] }}</div>
    </div>
</div>

<div class="card">
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.apps.index') }}" class="filter-form">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                class="form-control"
                style="max-width: 280px;"
                placeholder="Cari nama, pemilik, atau URL..."
            >
            <select name="category" class="form-control" style="max-width: 200px;">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if ($search !== '' || $selectedCategory !== '')
                <a href="{{ route('admin.apps.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table class="apps-table">
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Aplikasi</th>
                    <th>Kategori</th>
                    <th>Tautan URL</th>
                    <th>Status</th>
                    <th>Klik</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($apps as $app)
                    <tr>
                        <td style="font-variant-numeric: tabular-nums; font-weight: 600; color: var(--ink-muted);">
                            #{{ $app->sort_order }}
                        </td>
                        <td>
                            <div class="app-cell">
                                <span class="app-thumb" style="background-color: {{ $app->icon_url ? 'var(--surface-subtle)' : $app->accent_color }};">
                                    @if ($app->icon_url)
                                        <img src="{{ $app->icon_url }}" alt="Ikon {{ $app->name }}">
                                    @else
                                        {{ $app->initials }}
                                    @endif
                                </span>
                                <div>
                                    <div style="font-weight: 700; color: var(--ink);">
                                        {{ $app->name }}
                                        @if ($app->is_featured)
                                            <span title="Tampil di Proyek Unggulan" style="color: var(--warning); font-size: 12px; margin-left: 4px;">&#9733;</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 12px; color: var(--ink-muted);">
                                        {{ $app->owner_label ?: '—' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $app->category }}</td>
                        <td style="max-width: 240px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            @if (filled($app->url))
                                <a href="{{ $app->url }}" target="_blank" rel="noopener noreferrer" style="color: var(--accent); text-decoration: none;">
                                    {{ $app->url }}
                                </a>
                            @else
                                <span style="color: var(--ink-muted); font-style: italic;">Belum ditautkan</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $app->status }}">{{ $app->status_label }}</span>
                        </td>
                        <td style="font-variant-numeric: tabular-nums;">{{ $app->clicks_count }}</td>
                        <td>
                            <div class="row-actions">
                                <form method="POST" action="{{ route('admin.apps.toggle', $app) }}" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary btn-sm">
                                        {{ $app->status === 'active' ? 'Sembunyikan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <a href="{{ route('admin.apps.edit', $app) }}" class="btn btn-secondary btn-sm">Edit</a>

                                <form method="POST" action="{{ route('admin.apps.destroy', $app) }}" style="margin: 0;" onsubmit="return confirm('Hapus aplikasi &quot;{{ addslashes($app->name) }}&quot; dari portal?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--ink-muted);">
                            Belum ada aplikasi yang sesuai filter. Klik <strong>Tambah Aplikasi Baru</strong> untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
