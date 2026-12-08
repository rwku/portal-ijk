@extends('admin.layout')

@section('title', 'Pengaturan Portal — Admin Portal UPT-IJK')

@push('styles')
    .form-card {
        padding: 24px;
    }

    .upload-preview {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .upload-preview img.logo-prev {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        object-fit: cover;
        border: 1px solid var(--border);
    }

    .upload-preview img.bg-prev {
        width: 180px;
        height: 96px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--border);
    }

    .form-footer {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
    }
@endpush

@section('admin_content')
<div class="page-head">
    <div>
        <h1 class="page-title">Pengaturan Tampilan Portal</h1>
        <p class="page-desc">Sesuaikan judul portal, identitas UPT-IJK UNSADA, logo utama, wallpaper latar, dan tema bawaan.</p>
    </div>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-field">
                <label for="site_title">Judul Portal *</label>
                <input id="site_title" type="text" name="site_title" class="form-control" value="{{ old('site_title', $setting->site_title) }}" required>
                @error('site_title') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="institution_label">Label Institusi (Topbar) *</label>
                <input id="institution_label" type="text" name="institution_label" class="form-control" value="{{ old('institution_label', $setting->institution_label) }}" required>
                @error('institution_label') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field col-span-2">
                <label for="site_subtitle">Subjudul Portal</label>
                <input id="site_subtitle" type="text" name="site_subtitle" class="form-control" value="{{ old('site_subtitle', $setting->site_subtitle) }}">
                @error('site_subtitle') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="search_placeholder">Placeholder Kotak Pencarian *</label>
                <input id="search_placeholder" type="text" name="search_placeholder" class="form-control" value="{{ old('search_placeholder', $setting->search_placeholder) }}" required>
                @error('search_placeholder') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="default_theme">Tema Bawaan (Saat Pertama Dibuka) *</label>
                <select id="default_theme" name="default_theme" class="form-control" required>
                    <option value="dark" @selected(old('default_theme', $setting->default_theme) === 'dark')>Dark Mode (Ala Firefox New Tab)</option>
                    <option value="light" @selected(old('default_theme', $setting->default_theme) === 'light')>Light Mode (Terang Institusional)</option>
                </select>
                <span class="field-hint">Pengunjung tetap bisa mengganti tema kapan saja via tombol toggle Light/Dark.</span>
                @error('default_theme') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field col-span-2">
                <label for="footer_text">Teks Footer</label>
                <input id="footer_text" type="text" name="footer_text" class="form-control" value="{{ old('footer_text', $setting->footer_text) }}">
                @error('footer_text') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="logo_image">Logo Portal / UNSADA (Maks. 2 MB)</label>
                <input id="logo_image" type="file" name="logo_image" accept="image/png,image/jpeg,image/webp" class="form-control">
                <span class="field-hint">Jika kosong, otomatis menggunakan logo resmi Universitas Darma Persada.</span>
                @error('logo_image') <div class="field-error">{{ $message }}</div> @enderror

                @if ($setting->logo_url)
                    <div class="upload-preview">
                        <img src="{{ $setting->logo_url }}" alt="Logo saat ini" class="logo-prev">
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; cursor: pointer;">
                            <input type="checkbox" name="remove_logo" value="1">
                            <span>Hapus logo</span>
                        </label>
                    </div>
                @endif
            </div>

            <div class="form-field">
                <label for="background_image">Wallpaper Latar Belakang (Opsional, Maks. 4 MB)</label>
                <input id="background_image" type="file" name="background_image" accept="image/png,image/jpeg,image/webp" class="form-control">
                <span class="field-hint">Jika kosong, otomatis menampilkan foto lingkungan kampus UNSADA dengan lapisan redup lembut.</span>
                @error('background_image') <div class="field-error">{{ $message }}</div> @enderror

                @if ($setting->background_url)
                    <div class="upload-preview">
                        <img src="{{ $setting->background_url }}" alt="Wallpaper saat ini" class="bg-prev">
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; cursor: pointer;">
                            <input type="checkbox" name="remove_background" value="1">
                            <span>Hapus wallpaper</span>
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Simpan Pengaturan Portal</button>
        </div>
    </form>
</div>
@endsection
