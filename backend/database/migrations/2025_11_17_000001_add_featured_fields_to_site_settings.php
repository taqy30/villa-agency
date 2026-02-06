<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('site_settings', 'featured_badge')) {
                $table->string('featured_badge')->nullable()->after('carousel_slides');
            }

            if (!Schema::hasColumn('site_settings', 'featured_title')) {
                $table->string('featured_title')->nullable()->after('featured_badge');
            }

            if (!Schema::hasColumn('site_settings', 'featured_image_path')) {
                $table->string('featured_image_path')->nullable()->after('featured_title');
            }

            if (!Schema::hasColumn('site_settings', 'featured_icon_path')) {
                $table->string('featured_icon_path')->nullable()->after('featured_image_path');
            }

            if (!Schema::hasColumn('site_settings', 'featured_questions')) {
                $table->json('featured_questions')->nullable()->after('featured_icon_path');
            }

            if (!Schema::hasColumn('site_settings', 'featured_info_items')) {
                $table->json('featured_info_items')->nullable()->after('featured_questions');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach ([
                'featured_badge',
                'featured_title',
                'featured_image_path',
                'featured_icon_path',
                'featured_questions',
                'featured_info_items',
            ] as $column) {
                if (Schema::hasColumn('site_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

