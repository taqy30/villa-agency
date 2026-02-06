<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                // Brand settings
                $table->string('brand_type')->default('text'); // 'text' or 'logo'
                $table->string('brand_text')->nullable();
                $table->string('brand_logo_path')->nullable();
                // Topbar items (JSON)
                $table->json('topbar_items')->nullable();
                // Navbar items (JSON)
                $table->json('navbar_items')->nullable();
                // Carousel slides (JSON)
                $table->json('carousel_slides')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};

