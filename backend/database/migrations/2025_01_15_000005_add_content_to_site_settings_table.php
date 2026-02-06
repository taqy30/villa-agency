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
        Schema::table('site_settings', function (Blueprint $table) {
            // Add JSON columns if they don't exist
            if (!Schema::hasColumn('site_settings', 'topbar_items')) {
                $table->json('topbar_items')->nullable()->after('brand_logo_path');
            }
            if (!Schema::hasColumn('site_settings', 'navbar_items')) {
                $table->json('navbar_items')->nullable()->after('topbar_items');
            }
            if (!Schema::hasColumn('site_settings', 'carousel_slides')) {
                $table->json('carousel_slides')->nullable()->after('navbar_items');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['topbar_items', 'navbar_items', 'carousel_slides']);
        });
    }
};

