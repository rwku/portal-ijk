<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePortalSettingRequest;
use App\Models\PortalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortalSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'setting' => PortalSetting::current(),
        ]);
    }

    public function update(UpdatePortalSettingRequest $request): RedirectResponse
    {
        $setting = PortalSetting::current();
        $data = $request->validated();

        $logoPath = $setting->logo_path;
        if ($request->boolean('remove_logo') && $logoPath) {
            Storage::disk('public')->delete($logoPath);
            $logoPath = null;
        }
        if ($request->hasFile('logo_image')) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo_image')->store('portal/brand', 'public');
        }

        $backgroundPath = $setting->background_path;
        if ($request->boolean('remove_background') && $backgroundPath) {
            Storage::disk('public')->delete($backgroundPath);
            $backgroundPath = null;
        }
        if ($request->hasFile('background_image')) {
            if ($backgroundPath) {
                Storage::disk('public')->delete($backgroundPath);
            }
            $backgroundPath = $request->file('background_image')->store('portal/brand', 'public');
        }

        $setting->update([
            'site_title' => $data['site_title'],
            'site_subtitle' => $data['site_subtitle'] ?? null,
            'institution_label' => $data['institution_label'],
            'default_theme' => $data['default_theme'],
            'search_placeholder' => $data['search_placeholder'],
            'footer_text' => $data['footer_text'] ?? null,
            'logo_path' => $logoPath,
            'background_path' => $backgroundPath,
        ]);

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan tampilan Portal UPT-IJK berhasil disimpan.');
    }
}
