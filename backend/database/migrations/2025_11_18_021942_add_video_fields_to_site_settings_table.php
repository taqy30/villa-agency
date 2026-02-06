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
            if (!Schema::hasColumn('site_settings', 'video_badge')) {
                $table->string('video_badge')->nullable()->after('featured_info_items');
            }

            if (!Schema::hasColumn('site_settings', 'video_title')) {
                $table->string('video_title')->nullable()->after('video_badge');
            }

            if (!Schema::hasColumn('site_settings', 'video_thumbnail_path')) {
                $table->string('video_thumbnail_path')->nullable()->after('video_title');
            }

            if (!Schema::hasColumn('site_settings', 'video_url')) {
                $table->string('video_url')->nullable()->after('video_thumbnail_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach ([
                'video_badge',
                'video_title',
                'video_thumbnail_path',
                'video_url',
            ] as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
