<?php

namespace Tests\Feature;

use App\Models\PortalApp;
use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalIjkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_public_portal_displays_seeded_apps_search_and_theme_toggle(): void
    {
        $response = $this->get('/');

        $response->assertSuccessful();
        $response->assertSee('Portal Aplikasi UPT-IJK');
        $response->assertSee('Manajemen Aset');
        $response->assertSee('Proyek KP #2');
        $response->assertSee('Portal UNSADA');
        $response->assertSee('togglePortalTheme()');
        $response->assertDontSee('6 Slot Proyek Tim KP UPT-IJK');
        $response->assertSee('images/logo-unsada.png');
        $response->assertSee('images/kampus-unsada.jpg');
    }

    public function test_launching_active_app_increments_clicks_and_redirects(): void
    {
        $app = PortalApp::where('slug', 'manajemen-aset')->firstOrFail();
        $this->assertSame(0, $app->clicks_count);

        $response = $this->get(route('portal.go', $app));

        $response->assertRedirect('http://kp.test/admin/login');
        $this->assertSame(1, $app->fresh()->clicks_count);
    }

    public function test_launching_coming_soon_app_returns_to_portal_with_notice(): void
    {
        $app = PortalApp::where('slug', 'proyek-kp-2')->firstOrFail();

        $response = $this->get(route('portal.go', $app));

        $response->assertRedirect(route('portal.index'));
        $response->assertSessionHas('portal_notice');
        $this->assertSame(0, $app->fresh()->clicks_count);
    }

    public function test_guests_are_redirected_from_admin_routes(): void
    {
        $this->get('/admin/apps')->assertRedirect(route('login'));
        $this->get('/admin/settings')->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_crud_apps_with_image_uploads(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@ijk.unsada.ac.id')->firstOrFail();

        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.apps.index'));

        $this->assertAuthenticatedAs($admin);

        // Create app with icon + banner
        $storeResponse = $this->post(route('admin.apps.store'), [
            'name' => 'Helpdesk IT UNSADA',
            'description' => 'Sistem tiket gangguan jaringan & perangkat kampus.',
            'url' => 'https://helpdesk.ijk.unsada.ac.id',
            'category' => 'Proyek Tim KP',
            'owner_label' => 'Tim KP · Anggota 2',
            'accent_color' => '#0D9488',
            'status' => PortalApp::STATUS_ACTIVE,
            'is_featured' => '1',
            'open_in_new_tab' => '1',
            'sort_order' => 2,
            'icon_image' => UploadedFile::fake()->image('icon.png', 128, 128),
            'banner_image' => UploadedFile::fake()->image('banner.png', 640, 360),
        ]);

        $storeResponse->assertRedirect(route('admin.apps.index'));

        $created = PortalApp::where('slug', 'helpdesk-it-unsada')->firstOrFail();
        $this->assertNotNull($created->icon_path);
        $this->assertNotNull($created->banner_path);
        Storage::disk('public')->assertExists($created->icon_path);
        Storage::disk('public')->assertExists($created->banner_path);

        // Toggle status
        $this->patch(route('admin.apps.toggle', $created))
            ->assertRedirect(route('admin.apps.index'));
        $this->assertSame(PortalApp::STATUS_HIDDEN, $created->fresh()->status);

        // Update app and remove icon
        $oldIconPath = $created->icon_path;
        $this->put(route('admin.apps.update', $created), [
            'name' => 'Helpdesk IT UNSADA v2',
            'description' => 'Updated description.',
            'url' => 'https://helpdesk.ijk.unsada.ac.id',
            'category' => 'Proyek Tim KP',
            'owner_label' => 'Tim KP · Anggota 2',
            'accent_color' => '#2563EB',
            'status' => PortalApp::STATUS_ACTIVE,
            'is_featured' => '1',
            'open_in_new_tab' => '1',
            'sort_order' => 2,
            'remove_icon' => '1',
        ])->assertRedirect(route('admin.apps.index'));

        Storage::disk('public')->assertMissing($oldIconPath);
        $this->assertNull($created->fresh()->icon_path);

        // Delete app and verify banner cleanup
        $bannerPath = $created->fresh()->banner_path;
        $this->delete(route('admin.apps.destroy', $created))
            ->assertRedirect(route('admin.apps.index'));

        $this->assertDatabaseMissing('portal_apps', ['id' => $created->id]);
        Storage::disk('public')->assertMissing($bannerPath);
    }

    public function test_unsafe_javascript_url_is_rejected(): void
    {
        $admin = User::where('email', 'admin@ijk.unsada.ac.id')->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.apps.store'), [
            'name' => 'Bad App',
            'url' => 'javascript:alert(1)',
            'category' => 'Lainnya',
            'accent_color' => '#2563EB',
            'status' => PortalApp::STATUS_ACTIVE,
        ]);

        $response->assertSessionHasErrors('url');
    }

    public function test_admin_can_update_portal_settings_and_theme(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@ijk.unsada.ac.id')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_title' => 'Portal Resmi UPT-IJK UNSADA',
            'site_subtitle' => 'Gerbang Layanan Digital Kampus',
            'institution_label' => 'UPT-IJK UNSADA',
            'default_theme' => 'light',
            'search_placeholder' => 'Cari layanan...',
            'footer_text' => '© 2026 UNSADA',
            'logo_image' => UploadedFile::fake()->image('logo.png', 128, 128),
        ]);

        $response->assertRedirect(route('admin.settings.edit'));

        $setting = PortalSetting::current();
        $this->assertSame('Portal Resmi UPT-IJK UNSADA', $setting->site_title);
        $this->assertSame('light', $setting->default_theme);
        $this->assertNotNull($setting->logo_path);
        Storage::disk('public')->assertExists($setting->logo_path);
    }
}
