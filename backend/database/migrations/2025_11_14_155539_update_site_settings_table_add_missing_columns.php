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
            // Add brand_type if it doesn't exist
            if (!Schema::hasColumn('site_settings', 'brand_type')) {
                $table->string('brand_type')->default('text')->after('id');
            }
            
            // Add brand_text if it doesn't exist
            if (!Schema::hasColumn('site_settings', 'brand_text')) {
                $table->string('brand_text')->nullable()->after('brand_type');
            }
            
            // Add brand_logo_path if it doesn't exist
            if (!Schema::hasColumn('site_settings', 'brand_logo_path')) {
                $table->string('brand_logo_path')->nullable()->after('brand_text');
            }
            
            // Add topbar_items if it doesn't exist
            if (!Schema::hasColumn('site_settings', 'topbar_items')) {
                $table->json('topbar_items')->nullable()->after('brand_logo_path');
            }
            
            // Add navbar_items if it doesn't exist
            if (!Schema::hasColumn('site_settings', 'navbar_items')) {
                $table->json('navbar_items')->nullable()->after('topbar_items');
            }
            
            // Add carousel_slides if it doesn't exist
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
            if (Schema::hasColumn('site_settings', 'brand_type')) {
                $table->dropColumn('brand_type');
            }
            if (Schema::hasColumn('site_settings', 'brand_text')) {
                $table->dropColumn('brand_text');
            }
            if (Schema::hasColumn('site_settings', 'brand_logo_path')) {
                $table->dropColumn('brand_logo_path');
            }
            if (Schema::hasColumn('site_settings', 'topbar_items')) {
                $table->dropColumn('topbar_items');
            }
            if (Schema::hasColumn('site_settings', 'navbar_items')) {
                $table->dropColumn('navbar_items');
            }
            if (Schema::hasColumn('site_settings', 'carousel_slides')) {
                $table->dropColumn('carousel_slides');
            }
        });
    }
};
