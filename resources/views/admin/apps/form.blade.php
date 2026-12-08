@extends('admin.layout')

@section('title', ($isEdit ? 'Edit Aplikasi' : 'Tambah Aplikasi') . ' — Admin Portal UPT-IJK')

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

    .upload-preview img.icon-prev {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        object-fit: cover;
        border: 1px solid var(--border);
    }

    .upload-preview img.banner-prev {
        width: 180px;
        height: 92px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--border);
    }

    .color-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .color-row input[type="color"] {
        width: 44px;
        height: 40px;
        padding: 3px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-elevated);
        cursor: pointer;
    }

    .checkbox-stack {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        padding-top: 4px;
    }

    .checkbox-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--ink);
        cursor: pointer;
    }

    .form-footer {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }
@endpush

@section('admin_content')
<div class="page-head">
    <div>
        <h1 class="page-title">{{ $isEdit ? 'Edit Aplikasi: ' . $app->name : 'Tambah Aplikasi ke Portal' }}</h1>
        <p class="page-desc">Lengkapi nama, URL aplikasi, ikon persegi (untuk pintasan), dan gambar preview (opsional).</p>
    </div>

    <a href="{{ route('admin.apps.index') }}" class="btn btn-secondary">&larr; Kembali ke Daftar</a>
</div>

<div class="card form-card">
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.apps.update', $app) : route('admin.apps.store') }}"
        enctype="multipart/form-data"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="form-field">
                <label for="name">Nama Aplikasi *</label>
                <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $app->name) }}" required placeholder="Contoh: Sistem Manajemen Aset">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="owner_label">Pembuat / Unit Pemilik</label>
                <input id="owner_label" type="text" name="owner_label" class="form-control" value="{{ old('owner_label', $app->owner_label) }}" placeholder="Contoh: Ridwan Wahyu K. / UPT-IJK">
                @error('owner_label') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field col-span-2">
                <label for="url">URL Aplikasi Web</label>
                <input id="url" type="url" name="url" class="form-control" value="{{ old('url', $app->url) }}" placeholder="https://aset.ijk.unsada.ac.id atau http://kp.test/admin/login">
                <span class="field-hint">Boleh dikosongkan sementara jika statusnya <strong>Segera Hadir</strong> (belum di-hosting).</span>
                @error('url') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="category">Kategori *</label>
                <input id="category" type="text" name="category" list="categoryOptions" class="form-control" value="{{ old('category', $app->category) }}" required>
                <datalist id="categoryOptions">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}"></option>
                    @endforeach
                </datalist>
                <span class="field-hint">Pilih dari daftar atau ketik kategori baru.</span>
                @error('category') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="status">Status *</label>
                <select id="status" name="status" class="form-control" required>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $app->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="accent_color">Warna Aksen / Monogram *</label>
                <div class="color-row">
                    <input id="accent_picker" type="color" value="{{ old('accent_color', $app->accent_color ?: '#2563EB') }}" oninput="document.getElementById('accent_color').value = this.value.toUpperCase();">
                    <input id="accent_color" type="text" name="accent_color" class="form-control" value="{{ old('accent_color', $app->accent_color ?: '#2563EB') }}" required oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){document.getElementById('accent_picker').value=this.value;}">
                </div>
                <span class="field-hint">Digunakan saat ikon/banner belum diunggah.</span>
                @error('accent_color') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="sort_order">Urutan Tampil</label>
                <input id="sort_order" type="number" name="sort_order" min="0" max="9999" class="form-control" value="{{ old('sort_order', $app->sort_order ?? 0) }}">
                <span class="field-hint">Angka lebih kecil tampil lebih awal (1, 2, 3, ...).</span>
                @error('sort_order') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field col-span-2">
                <label for="description">Deskripsi Singkat</label>
                <textarea id="description" name="description" class="form-control" placeholder="Jelaskan fungsi utama aplikasi ini dalam 1–2 kalimat singkat...">{{ old('description', $app->description) }}</textarea>
                @error('description') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="icon_image">Gambar Ikon / Logo (Persegi, maks. 2 MB)</label>
                <input id="icon_image" type="file" name="icon_image" accept="image/png,image/jpeg,image/webp" class="form-control">
                <span class="field-hint">Format PNG, JPG, atau WEBP. Rekomendasi rasio 1:1 (misal 256&times;256 px).</span>
                @error('icon_image') <div class="field-error">{{ $message }}</div> @enderror

                @if ($isEdit && $app->icon_url)
                    <div class="upload-preview">
                        <img src="{{ $app->icon_url }}" alt="Ikon saat ini" class="icon-prev">
                        <label class="checkbox-item">
                            <input type="checkbox" name="remove_icon" value="1">
                            <span>Hapus ikon saat ini</span>
                        </label>
                    </div>
                @endif
            </div>

            <div class="form-field">
                <label for="banner_image">Gambar Preview / Banner (Opsional, maks. 4 MB)</label>
                <input id="banner_image" type="file" name="banner_image" accept="image/png,image/jpeg,image/webp" class="form-control">
                <span class="field-hint">Tampil pada kartu Proyek Unggulan (rasio 16:9).</span>
                @error('banner_image') <div class="field-error">{{ $message }}</div> @enderror

                @if ($isEdit && $app->banner_url)
                    <div class="upload-preview">
                        <img src="{{ $app->banner_url }}" alt="Banner saat ini" class="banner-prev">
                        <label class="checkbox-item">
                            <input type="checkbox" name="remove_banner" value="1">
                            <span>Hapus banner saat ini</span>
                        </label>
                    </div>
                @endif
            </div>

            <div class="form-field col-span-2">
                <label>Opsi Tampilan</label>
                <div class="checkbox-stack">
                    <label class="checkbox-item">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $app->is_featured))>
                        <span>Tampilkan juga di bagian <strong>Proyek Tim KP &amp; Unggulan</strong></span>
                    </label>

                    <label class="checkbox-item">
                        <input type="checkbox" name="open_in_new_tab" value="1" @checked(old('open_in_new_tab', $app->open_in_new_tab ?? true))>
                        <span>Buka aplikasi di tab browser baru</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('admin.apps.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Aplikasi' }}
            </button>
        </div>
    </form>
</div>
@endsection
