# Portal Aplikasi UPT-IJK — Universitas Darma Persada

**Portal Aplikasi UPT-IJK** adalah halaman launcher terpadu bergaya *Firefox New Tab × Portal UNSADA* untuk menghubungkan seluruh proyek web tim Kerja Praktik (6 proyek aplikasi) beserta tautan resmi layanan Universitas Darma Persada dalam satu pintu akses. Dibangun menggunakan **Laravel 13**, **Tailwind CSS v4**, dan mendukung **SQLite** (super ringan, langsung jalan) maupun **MySQL/MariaDB**.

---

## Fitur Utama

- **App Launcher Modern (Light & Dark Mode):** Tampilan kartu aplikasi bersih, responsif, dan dilengkapi tombol switch tema Terang/Gelap yang tersimpan di browser pengguna.
- **Pencarian Instan & Filter Kategori:** Mencari aplikasi berdasarkan nama, deskripsi, atau pemilik/pengembang secara real-time, serta filter kategori (`Proyek Tim KP`, `Portal UNSADA`, `Layanan UPT-IJK`, dll.).
- **6 Slot Proyek Tim KP Siap Pakai:** Sudah dilengkapi 6 kartu proyek KP (dengan kartu #1 **Manajemen Aset** aktif) beserta tautan resmi kampus UNSADA.
- **Panel Admin Kelola Portal (`/login` → `/admin/apps`):**
  - Tambah, edit, aktifkan/nonaktifkan, atau hapus tautan aplikasi kapan saja tanpa menyentuh kode.
  - Upload **ikon aplikasi**, **banner kartu**, **logo institusi**, dan **wallpaper latar belakang** langsung dari browser.
  - Pengaturan tampilan portal (judul, subjudul, tema default, teks footer) melalui `/admin/settings`.
- **Statistik Klik (`/go/{slug}`):** Mencatat jumlah akses tiap aplikasi sebelum mengarahkan pengguna ke URL tujuan.

---

## Persyaratan Server

- **PHP:** `>= 8.3`
- **Ekstensi PHP Wajib:** `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite` (default) atau `pdo_mysql`, `tokenizer`, `xml`
- **Composer:** `>= 2.x`
- **Web Server:** Nginx atau Apache (dengan `mod_rewrite` aktif)

> **Catatan Frontend:** Node.js **tidak wajib** di server produksi karena tampilan Portal menggunakan CSS mandiri tanpa memerlukan proses build Vite saat runtime.

---

## Panduan Instalasi Lokal (Laragon / Development)

```bash
# 1. Clone repository
git clone https://github.com/rwku/portal-ijk.git
cd portal-ijk

# 2. Install dependency PHP
composer install

# 3. Salin file environment & buat file SQLite
cp .env.example .env
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate

# 4. Jalankan migrasi & seeder awal
php artisan migrate --seed

# 5. Buat symlink storage untuk upload ikon/logo/wallpaper
php artisan storage:link

# 6. Jalankan server lokal (atau akses via Virtual Host Laragon, misal http://portal-ijk.test)
php artisan serve
```

---

## Panduan Deploy ke Production / Hosting

### Urutan Deploy yang Disarankan (Portal + Aplikasi Tim KP)

1. **Deploy Portal UPT-IJK terlebih dahulu** (misal di `https://portal-ijk.unsada.ac.id`).
2. **Deploy Aplikasi Manajemen Aset (`KP`)** (misal di `https://aset.ijk.unsada.ac.id`) dan isi `PORTAL_URL=https://portal-ijk.unsada.ac.id` pada `.env` aplikasi `KP`.
3. **Hubungkan Proyek Tim KP lainnya (#2 s.d. #6):** Setelah masing-masing proyek tim KP selesai di-hosting, cukup login ke Panel Admin Portal (`/login` → `/admin/apps`), lalu masukkan URL hosting, ubah status menjadi **Aktif**, dan unggah ikon/banner tiap proyek.

---

### A. Deploy di VPS (Ubuntu / Debian + Nginx atau Apache)

#### 1. Clone Repository ke Server

```bash
cd /var/www
git clone https://github.com/rwku/portal-ijk.git portal-ijk
cd portal-ijk
```

#### 2. Install Dependency Production

```bash
composer install --no-dev --optimize-autoloader
```

#### 3. Konfigurasi File `.env`

```bash
cp .env.example .env
nano .env
```

Sesuaikan nilai berikut untuk environment production:

```dotenv
APP_NAME="Portal Aplikasi UPT-IJK"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://portal-ijk.unsada.ac.id
APP_TIMEZONE=Asia/Jakarta

# URL default kartu "Manajemen Aset" saat seeder pertama kali dijalankan
ASSET_APP_URL=https://aset.ijk.unsada.ac.id/admin/login

APP_LOCALE=id
APP_FALLBACK_LOCALE=en

# Opsi 1 (Default — Paling Ringan): SQLite
DB_CONNECTION=sqlite

# Opsi 2 (Opsional — Jika ingin memakai MySQL/MariaDB):
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=portal_ijk
# DB_USERNAME=user_db_anda
# DB_PASSWORD=password_db_anda

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

> **Catatan HTTPS:** Aplikasi sudah dilengkapi `trustProxies(at: '*')` dan otomatis memaksa skema `https://` di production ketika `APP_URL` menggunakan `https://`.

#### 4. Siapkan Database, Generate Key, Migrasi & Optimasi

Jika memakai **SQLite** (default):

```bash
touch database/database.sqlite
```

Lalu jalankan perintah berikut:

```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize
```

#### 5. Atur Hak Akses Folder (Linux)

> **Penting untuk SQLite:** Folder `database/` dan file `database/database.sqlite` wajib dapat ditulis oleh user web server (`www-data`) agar portal dapat menyimpan perubahan aplikasi dan menghitung statistik klik.

```bash
sudo chown -R www-data:www-data /var/www/portal-ijk
sudo chmod -R 775 /var/www/portal-ijk/storage /var/www/portal-ijk/bootstrap/cache /var/www/portal-ijk/database
```

#### 6. Contoh Konfigurasi Web Server

Pastikan **Document Root** selalu mengarah ke folder **`/public`**.

**Nginx (`/etc/nginx/sites-available/portal-ijk.conf`):**

```nginx
server {
    listen 80;
    server_name portal-ijk.unsada.ac.id;
    root /var/www/portal-ijk/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan Nginx dan pasang SSL (Certbot):

```bash
sudo ln -s /etc/nginx/sites-available/portal-ijk.conf /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d portal-ijk.unsada.ac.id
```

**Apache (VirtualHost):**

```apache
<VirtualHost *:80>
    ServerName portal-ijk.unsada.ac.id
    DocumentRoot /var/www/portal-ijk/public

    <Directory /var/www/portal-ijk/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

---

### B. Deploy di Shared Hosting / cPanel

1. Clone / upload proyek ke `/home/user/portal-ijk`.
2. Arahkan **Document Root** domain/subdomain (`portal-ijk.unsada.ac.id`) ke `/home/user/portal-ijk/public`.
3. Pilih versi **PHP 8.3** di **MultiPHP Manager / Select PHP Version** dan pastikan `pdo_sqlite` (atau `pdo_mysql`) serta `fileinfo` aktif.
4. Salin `.env.example` menjadi `.env`, isi `APP_URL`, `ASSET_APP_URL`, dan konfigurasi database.
5. Jalankan `composer install --no-dev --optimize-autoloader`, `php artisan key:generate`, `php artisan migrate --force`, `php artisan db:seed --force`, `php artisan storage:link`, dan `php artisan optimize` (tidak membutuhkan Node.js di server).

---

### C. Perintah Update Saat Ada Perubahan Baru dari GitHub

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

---

## Akun Admin Default & Daftar Route

- **Halaman Portal Publik:** `/`
- **Login Admin Portal:** `/login`
- **Kelola Daftar Aplikasi (6 Proyek KP & Layanan):** `/admin/apps`
- **Pengaturan Tampilan (Logo, Wallpaper, Judul, Tema):** `/admin/settings`

| Field | Nilai Default Seeder |
| :--- | :--- |
| **Email** | `admin@ijk.unsada.ac.id` |
| **Password** | `password` |

> **PENTING (Keamanan Production):** Segera ganti password akun admin setelah deploy! Anda dapat menggantinya via Tinker di server:
> ```bash
> php artisan tinker --execute 'App\Models\User::where("email", "admin@ijk.unsada.ac.id")->update(["password" => Illuminate\Support\Facades\Hash::make("PasswordBaruYangKuat!")]);'
> ```

---

## Menjalankan Pengujian (Testing)

```bash
php artisan test --compact
```

## Lisensi

Proyek Kerja Praktik — UPT Infrastruktur dan Jaringan Komputer, Universitas Darma Persada (UNSADA).
