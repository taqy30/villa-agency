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
        // Remove English translation fields from site_settings table
        Schema::table('site_settings', function (Blueprint $table) {
            $columns = [
                'featured_badge_en',
                'featured_title_en',
                'video_badge_en',
                'video_title_en',
                'best_deal_badge_en',
                'best_deal_title_en',
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
        
        // Remove English translation fields from contact_settings table
        Schema::table('contact_settings', function (Blueprint $table) {
            $columns = [
                'contact_badge_en',
                'contact_title_en',
                'contact_description_en',
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('contact_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
        
        // Remove English translation fields from properties_page_settings table
        Schema::table('properties_page_settings', function (Blueprint $table) {
            $columns = [
                'breadcrumb_text_en',
                'title_text_en',
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('properties_page_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add English translation fields to site_settings table (if needed for rollback)
        Schema::table('site_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('site_settings', 'featured_badge_en')) {
                $table->string('featured_badge_en')->nullable()->after('featured_badge_id');
            }
            if (!Schema::hasColumn('site_settings', 'featured_title_en')) {
                $table->string('featured_title_en')->nullable()->after('featured_title_id');
            }
            if (!Schema::hasColumn('site_settings', 'video_badge_en')) {
                $table->string('video_badge_en')->nullable()->after('video_badge_id');
            }
            if (!Schema::hasColumn('site_settings', 'video_title_en')) {
                $table->string('video_title_en')->nullable()->after('video_title_id');
            }
            if (!Schema::hasColumn('site_settings', 'best_deal_badge_en')) {
                $table->string('best_deal_badge_en')->nullable()->after('best_deal_badge_id');
            }
            if (!Schema::hasColumn('site_settings', 'best_deal_title_en')) {
                $table->string('best_deal_title_en')->nullable()->after('best_deal_title_id');
            }
        });
        
        // Re-add English translation fields to contact_settings table
        Schema::table('contact_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_settings', 'contact_badge_en')) {
                $table->string('contact_badge_en')->nullable()->after('contact_badge_id');
            }
            if (!Schema::hasColumn('contact_settings', 'contact_title_en')) {
                $table->string('contact_title_en')->nullable()->after('contact_title_id');
            }
            if (!Schema::hasColumn('contact_settings', 'contact_description_en')) {
                $table->text('contact_description_en')->nullable()->after('contact_description_id');
            }
        });
        
        // Re-add English translation fields to properties_page_settings table
        Schema::table('properties_page_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('properties_page_settings', 'breadcrumb_text_en')) {
                $table->string('breadcrumb_text_en')->nullable()->after('breadcrumb_text_id');
            }
            if (!Schema::hasColumn('properties_page_settings', 'title_text_en')) {
                $table->string('title_text_en')->nullable()->after('title_text_id');
            }
        });
    }
};
