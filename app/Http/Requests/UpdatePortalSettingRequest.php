<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePortalSettingRequest extends FormRequest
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
            'site_title' => ['required', 'string', 'max:150'],
            'site_subtitle' => ['nullable', 'string', 'max:255'],
            'institution_label' => ['required', 'string', 'max:150'],
            'default_theme' => ['required', 'string', Rule::in(['dark', 'light'])],
            'search_placeholder' => ['required', 'string', 'max:180'],
            'footer_text' => ['nullable', 'string', 'max:255'],
            'logo_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'background_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_background' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'site_title.required' => 'Judul portal wajib diisi.',
            'institution_label.required' => 'Nama institusi wajib diisi.',
            'logo_image.image' => 'File logo harus berupa gambar (PNG, JPG, atau WEBP).',
            'background_image.image' => 'File wallpaper harus berupa gambar (PNG, JPG, atau WEBP).',
        ];
    }
}
