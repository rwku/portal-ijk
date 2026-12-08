<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortalAppRequest;
use App\Http\Requests\UpdatePortalAppRequest;
use App\Models\PortalApp;
use App\Models\PortalSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortalAppController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $apps = PortalApp::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('owner_label', 'like', "%{$search}%")
                        ->orWhere('url', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $stats = [
            'total' => PortalApp::query()->count(),
            'active' => PortalApp::query()->where('status', PortalApp::STATUS_ACTIVE)->count(),
            'coming_soon' => PortalApp::query()->where('status', PortalApp::STATUS_COMING_SOON)->count(),
            'clicks' => (int) PortalApp::query()->sum('clicks_count'),
        ];

        $categories = PortalApp::query()
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->merge(PortalApp::CATEGORIES)
            ->unique()
            ->values();

        return view('admin.apps.index', [
            'setting' => PortalSetting::current(),
            'apps' => $apps,
            'stats' => $stats,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $category,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) PortalApp::query()->max('sort_order')) + 1;

        return view('admin.apps.form', [
            'setting' => PortalSetting::current(),
            'app' => new PortalApp([
                'category' => 'Proyek Tim KP',
                'accent_color' => '#2563EB',
                'status' => PortalApp::STATUS_ACTIVE,
                'is_featured' => true,
                'open_in_new_tab' => true,
                'sort_order' => $nextOrder,
            ]),
            'isEdit' => false,
            'categories' => PortalApp::CATEGORIES,
            'statuses' => PortalApp::STATUS_LABELS,
        ]);
    }

    public function store(StorePortalAppRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $iconPath = $request->hasFile('icon_image')
            ? $request->file('icon_image')->store('portal/icons', 'public')
            : null;

        $bannerPath = $request->hasFile('banner_image')
            ? $request->file('banner_image')->store('portal/banners', 'public')
            : null;

        PortalApp::query()->create([
            'name' => $data['name'],
            'slug' => PortalApp::generateUniqueSlug($data['name']),
            'description' => $data['description'] ?? null,
            'url' => $data['url'] ?? null,
            'category' => $data['category'],
            'owner_label' => $data['owner_label'] ?? null,
            'icon_path' => $iconPath,
            'banner_path' => $bannerPath,
            'accent_color' => $data['accent_color'],
            'status' => $data['status'],
            'is_featured' => $request->boolean('is_featured'),
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.apps.index')
            ->with('status', 'Aplikasi berhasil ditambahkan ke Portal UPT-IJK.');
    }

    public function edit(PortalApp $portalApp): View
    {
        return view('admin.apps.form', [
            'setting' => PortalSetting::current(),
            'app' => $portalApp,
            'isEdit' => true,
            'categories' => PortalApp::CATEGORIES,
            'statuses' => PortalApp::STATUS_LABELS,
        ]);
    }

    public function update(UpdatePortalAppRequest $request, PortalApp $portalApp): RedirectResponse
    {
        $data = $request->validated();

        $iconPath = $portalApp->icon_path;
        if ($request->boolean('remove_icon') && $iconPath) {
            Storage::disk('public')->delete($iconPath);
            $iconPath = null;
        }
        if ($request->hasFile('icon_image')) {
            if ($iconPath) {
                Storage::disk('public')->delete($iconPath);
            }
            $iconPath = $request->file('icon_image')->store('portal/icons', 'public');
        }

        $bannerPath = $portalApp->banner_path;
        if ($request->boolean('remove_banner') && $bannerPath) {
            Storage::disk('public')->delete($bannerPath);
            $bannerPath = null;
        }
        if ($request->hasFile('banner_image')) {
            if ($bannerPath) {
                Storage::disk('public')->delete($bannerPath);
            }
            $bannerPath = $request->file('banner_image')->store('portal/banners', 'public');
        }

        $portalApp->update([
            'name' => $data['name'],
            'slug' => PortalApp::generateUniqueSlug($data['name'], $portalApp->id),
            'description' => $data['description'] ?? null,
            'url' => $data['url'] ?? null,
            'category' => $data['category'],
            'owner_label' => $data['owner_label'] ?? null,
            'icon_path' => $iconPath,
            'banner_path' => $bannerPath,
            'accent_color' => $data['accent_color'],
            'status' => $data['status'],
            'is_featured' => $request->boolean('is_featured'),
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.apps.index')
            ->with('status', "Data aplikasi \"{$portalApp->name}\" berhasil diperbarui.");
    }

    public function toggleStatus(PortalApp $portalApp): RedirectResponse
    {
        $nextStatus = $portalApp->status === PortalApp::STATUS_ACTIVE
            ? PortalApp::STATUS_HIDDEN
            : PortalApp::STATUS_ACTIVE;

        $portalApp->update(['status' => $nextStatus]);

        return redirect()
            ->route('admin.apps.index')
            ->with('status', "Status \"{$portalApp->name}\" diubah menjadi {$portalApp->status_label}.");
    }

    public function destroy(PortalApp $portalApp): RedirectResponse
    {
        if ($portalApp->icon_path) {
            Storage::disk('public')->delete($portalApp->icon_path);
        }

        if ($portalApp->banner_path) {
            Storage::disk('public')->delete($portalApp->banner_path);
        }

        $name = $portalApp->name;
        $portalApp->delete();

        return redirect()
            ->route('admin.apps.index')
            ->with('status', "Aplikasi \"{$name}\" berhasil dihapus dari portal.");
    }
}
