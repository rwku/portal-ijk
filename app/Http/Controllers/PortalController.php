<?php

namespace App\Http\Controllers;

use App\Models\PortalApp;
use App\Models\PortalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(): View
    {
        $setting = PortalSetting::current();
        $apps = PortalApp::query()->visibleOnPortal()->get();
        $featuredApps = $apps->where('is_featured', true)->values();
        $categories = $apps->pluck('category')->filter()->unique()->values();

        return view('portal.index', [
            'setting' => $setting,
            'apps' => $apps,
            'featuredApps' => $featuredApps,
            'categories' => $categories,
        ]);
    }

    public function launch(PortalApp $portalApp): RedirectResponse
    {
        if (! $portalApp->isLaunchable()) {
            return redirect()
                ->route('portal.index')
                ->with('portal_notice', "Aplikasi \"{$portalApp->name}\" saat ini berstatus {$portalApp->status_label} dan belum dapat diakses.");
        }

        $portalApp->increment('clicks_count');

        return redirect()->away((string) $portalApp->url);
    }
}
