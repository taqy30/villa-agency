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
            // Featured section
            if (!Schema::hasColumn('site_settings', 'featured_badge_en')) {
                $table->string('featured_badge_en')->nullable()->after('featured_badge');
            }
            if (!Schema::hasColumn('site_settings', 'featured_badge_id')) {
                $table->string('featured_badge_id')->nullable()->after('featured_badge_en');
            }
            if (!Schema::hasColumn('site_settings', 'featured_title_en')) {
                $table->string('featured_title_en')->nullable()->after('featured_title');
            }
            if (!Schema::hasColumn('site_settings', 'featured_title_id')) {
                $table->string('featured_title_id')->nullable()->after('featured_title_en');
            }
            
            // Video section
            if (!Schema::hasColumn('site_settings', 'video_badge_en')) {
                $table->string('video_badge_en')->nullable()->after('video_badge');
            }
            if (!Schema::hasColumn('site_settings', 'video_badge_id')) {
                $table->string('video_badge_id')->nullable()->after('video_badge_en');
            }
            if (!Schema::hasColumn('site_settings', 'video_title_en')) {
                $table->string('video_title_en')->nullable()->after('video_title');
            }
            if (!Schema::hasColumn('site_settings', 'video_title_id')) {
                $table->string('video_title_id')->nullable()->after('video_title_en');
            }
            
            // Best Deal section
            if (!Schema::hasColumn('site_settings', 'best_deal_badge_en')) {
                $table->string('best_deal_badge_en')->nullable()->after('best_deal_badge');
            }
            if (!Schema::hasColumn('site_settings', 'best_deal_badge_id')) {
                $table->string('best_deal_badge_id')->nullable()->after('best_deal_badge_en');
            }
            if (!Schema::hasColumn('site_settings', 'best_deal_title_en')) {
                $table->string('best_deal_title_en')->nullable()->after('best_deal_title');
            }
            if (!Schema::hasColumn('site_settings', 'best_deal_title_id')) {
                $table->string('best_deal_title_id')->nullable()->after('best_deal_title_en');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $columns = [
                'featured_badge_en', 'featured_badge_id',
                'featured_title_en', 'featured_title_id',
                'video_badge_en', 'video_badge_id',
                'video_title_en', 'video_title_id',
                'best_deal_badge_en', 'best_deal_badge_id',
                'best_deal_title_en', 'best_deal_title_id',
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};




























