<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_apps', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('category', 80)->default('Proyek Tim KP');
            $table->string('owner_label', 100)->nullable();
            $table->string('icon_path', 255)->nullable();
            $table->string('banner_path', 255)->nullable();
            $table->string('accent_color', 20)->default('#2563EB');
            $table->string('status', 30)->default('active');
            $table->boolean('is_featured')->default(false);
            $table->boolean('open_in_new_tab')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'sort_order']);
            $table->index(['category', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_apps');
    }
};
