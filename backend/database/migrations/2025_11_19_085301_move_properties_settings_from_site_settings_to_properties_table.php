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
        // Add columns to properties table
        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'page_background_image')) {
                $table->string('page_background_image')->nullable()->after('featured_image')->comment('Background image untuk halaman Properties listing');
            }
            if (!Schema::hasColumn('properties', 'page_background_blur')) {
                $table->integer('page_background_blur')->default(0)->after('page_background_image')->comment('Blur intensity untuk background properties page (0-20px)');
            }
        });

        // Copy data from site_settings to first property (if exists)
        if (Schema::hasTable('site_settings') && Schema::hasTable('properties')) {
            $siteSetting = \DB::table('site_settings')->first();
            $firstProperty = \DB::table('properties')->first();
            
            if ($siteSetting && $firstProperty) {
                \DB::table('properties')
                    ->where('id', $firstProperty->id)
                    ->update([
                        'page_background_image' => $siteSetting->properties_background_image ?? null,
                        'page_background_blur' => $siteSetting->properties_blur ?? 0,
                    ]);
            }
        }

        // Remove columns from site_settings
        Schema::table('site_settings', function (Blueprint $table) {
            if (Schema::hasColumn('site_settings', 'properties_background_image')) {
                $table->dropColumn('properties_background_image');
            }
            if (Schema::hasColumn('site_settings', 'properties_blur')) {
                $table->dropColumn('properties_blur');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add columns back to site_settings
        Schema::table('site_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('site_settings', 'properties_background_image')) {
                $table->string('properties_background_image')->nullable()->after('best_deal_tabs');
            }
            if (!Schema::hasColumn('site_settings', 'properties_blur')) {
                $table->integer('properties_blur')->default(0)->after('properties_background_image');
            }
        });

        // Copy data back from first property to site_settings
        if (Schema::hasTable('properties') && Schema::hasTable('site_settings')) {
            $firstProperty = \DB::table('properties')->first();
            $siteSetting = \DB::table('site_settings')->first();
            
            if ($firstProperty && $siteSetting) {
                \DB::table('site_settings')
                    ->where('id', $siteSetting->id)
                    ->update([
                        'properties_background_image' => $firstProperty->page_background_image ?? null,
                        'properties_blur' => $firstProperty->page_background_blur ?? 0,
                    ]);
            }
        }

        // Remove columns from properties
        Schema::table('properties', function (Blueprint $table) {
            if (Schema::hasColumn('properties', 'page_background_image')) {
                $table->dropColumn('page_background_image');
            }
            if (Schema::hasColumn('properties', 'page_background_blur')) {
                $table->dropColumn('page_background_blur');
            }
        });
    }
};
