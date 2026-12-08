<?php

namespace App\Http\Requests;

use App\Models\PortalApp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePortalAppRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'category' => ['required', 'string', 'max:80'],
            'owner_label' => ['nullable', 'string', 'max:100'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => ['required', 'string', Rule::in(array_keys(PortalApp::STATUS_LABELS))],
            'is_featured' => ['nullable', 'boolean'],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'icon_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'banner_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'remove_icon' => ['nullable', 'boolean'],
            'remove_banner' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama aplikasi wajib diisi.',
            'url.url' => 'Tautan URL harus diawali http:// atau https://.',
            'accent_color.regex' => 'Warna aksen harus berformat heksadesimal (#RRGGBB).',
            'icon_image.image' => 'File ikon harus berupa gambar (PNG, JPG, atau WEBP).',
            'icon_image.max' => 'Ukuran gambar ikon maksimal 2 MB.',
            'banner_image.image' => 'File banner harus berupa gambar (PNG, JPG, atau WEBP).',
            'banner_image.max' => 'Ukuran gambar banner maksimal 4 MB.',
        ];
    }
}
