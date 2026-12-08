<?php

namespace Database\Seeders;

use App\Models\PortalApp;
use App\Models\PortalSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@ijk.unsada.ac.id'],
            [
                'name' => 'Administrator UPT-IJK',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        PortalSetting::current();

        $apps = [
            [
                'name' => 'Manajemen Aset',
                'slug' => 'manajemen-aset',
                'description' => 'Inventaris perangkat keras, kalkulasi depresiasi otomatis, peminjaman, log maintenance, dan Multi-Satker RBAC UPT-IJK.',
                'url' => config('app.asset_app_url'),
                'category' => 'Proyek Tim KP',
                'owner_label' => 'Ridwan Wahyu K.',
                'accent_color' => '#2563EB',
                'status' => PortalApp::STATUS_ACTIVE,
                'is_featured' => true,
                'open_in_new_tab' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Proyek KP #2',
                'slug' => 'proyek-kp-2',
                'description' => 'Slot aplikasi tim KP ke-2. Ubah nama, gambar ikon, banner, dan tautan hosting melalui menu Kelola Portal.',
                'url' => null,
                'category' => 'Proyek Tim KP',
                'owner_label' => 'Tim KP · Anggota 2',
                'accent_color' => '#0D9488',
                'status' => PortalApp::STATUS_COMING_SOON,
                'is_featured' => true,
                'open_in_new_tab' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Proyek KP #3',
                'slug' => 'proyek-kp-3',
                'description' => 'Slot aplikasi tim KP ke-3. Siap dihubungkan ke domain atau subdomain setelah proses hosting selesai.',
                'url' => null,
                'category' => 'Proyek Tim KP',
                'owner_label' => 'Tim KP · Anggota 3',
                'accent_color' => '#D97706',
                'status' => PortalApp::STATUS_COMING_SOON,
                'is_featured' => true,
                'open_in_new_tab' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Proyek KP #4',
                'slug' => 'proyek-kp-4',
                'description' => 'Slot aplikasi tim KP ke-4. Siap diisi deskripsi layanan, logo aplikasi, dan tautan akses web.',
                'url' => null,
                'category' => 'Proyek Tim KP',
                'owner_label' => 'Tim KP · Anggota 4',
                'accent_color' => '#7C3AED',
                'status' => PortalApp::STATUS_COMING_SOON,
                'is_featured' => true,
                'open_in_new_tab' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Proyek KP #5',
                'slug' => 'proyek-kp-5',
                'description' => 'Slot aplikasi tim KP ke-5. Siap dihubungkan ke layanan web internal UPT-IJK UNSADA.',
                'url' => null,
                'category' => 'Proyek Tim KP',
                'owner_label' => 'Tim KP · Anggota 5',
                'accent_color' => '#E11D48',
                'status' => PortalApp::STATUS_COMING_SOON,
                'is_featured' => true,
                'open_in_new_tab' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Proyek KP #6',
                'slug' => 'proyek-kp-6',
                'description' => 'Slot aplikasi tim KP ke-6. Siap ditambahkan tautan aplikasi dan tampilan kartu ringkas.',
                'url' => null,
                'category' => 'Proyek Tim KP',
                'owner_label' => 'Tim KP · Anggota 6',
                'accent_color' => '#059669',
                'status' => PortalApp::STATUS_COMING_SOON,
                'is_featured' => true,
                'open_in_new_tab' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Portal UNSADA',
                'slug' => 'portal-unsada',
                'description' => 'Portal resmi layanan akademik dan sistem informasi Universitas Darma Persada.',
                'url' => 'https://portal.unsada.id',
                'category' => 'Portal UNSADA',
                'owner_label' => 'Universitas Darma Persada',
                'accent_color' => '#1D4ED8',
                'status' => PortalApp::STATUS_ACTIVE,
                'is_featured' => false,
                'open_in_new_tab' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Website UNSADA',
                'slug' => 'website-unsada',
                'description' => 'Situs web utama Universitas Darma Persada untuk informasi kampus dan pengumuman.',
                'url' => 'https://www.unsada.ac.id',
                'category' => 'Portal UNSADA',
                'owner_label' => 'Universitas Darma Persada',
                'accent_color' => '#0284C7',
                'status' => PortalApp::STATUS_ACTIVE,
                'is_featured' => false,
                'open_in_new_tab' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'SI UNSADA',
                'slug' => 'si-unsada',
                'description' => 'Pusat layanan sistem informasi dan akademik Universitas Darma Persada.',
                'url' => 'https://si.unsada.ac.id',
                'category' => 'Layanan UPT-IJK',
                'owner_label' => 'UPT-IJK UNSADA',
                'accent_color' => '#4F46E5',
                'status' => PortalApp::STATUS_ACTIVE,
                'is_featured' => false,
                'open_in_new_tab' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($apps as $app) {
            PortalApp::query()->updateOrCreate(
                ['slug' => $app['slug']],
                $app,
            );
        }
    }
}
