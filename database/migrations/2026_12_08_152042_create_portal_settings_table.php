<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_title', 150)->default('Portal Aplikasi UPT-IJK');
            $table->string('site_subtitle', 255)->default('Universitas Darma Persada · Pusat Akses Layanan & Proyek Tim KP');
            $table->string('institution_label', 150)->default('UPT Infrastruktur & Jaringan Komputer · UNSADA');
            $table->string('logo_path', 255)->nullable();
            $table->string('background_path', 255)->nullable();
            $table->string('default_theme', 10)->default('dark');
            $table->string('search_placeholder', 180)->default('Cari aplikasi, proyek tim KP, atau layanan kampus...');
            $table->string('footer_text', 255)->default('© 2026 UPT Infrastruktur dan Jaringan Komputer — Universitas Darma Persada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_settings');
    }
};
