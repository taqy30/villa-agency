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
        Schema::table('properties_page_settings', function (Blueprint $table) {
            // Breadcrumb text
            if (!Schema::hasColumn('properties_page_settings', 'breadcrumb_text_en')) {
                $table->string('breadcrumb_text_en')->nullable()->after('breadcrumb_text');
            }
            if (!Schema::hasColumn('properties_page_settings', 'breadcrumb_text_id')) {
                $table->string('breadcrumb_text_id')->nullable()->after('breadcrumb_text_en');
            }
            
            // Title text
            if (!Schema::hasColumn('properties_page_settings', 'title_text_en')) {
                $table->string('title_text_en')->nullable()->after('title_text');
            }
            if (!Schema::hasColumn('properties_page_settings', 'title_text_id')) {
                $table->string('title_text_id')->nullable()->after('title_text_en');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties_page_settings', function (Blueprint $table) {
            if (Schema::hasColumn('properties_page_settings', 'breadcrumb_text_en')) {
                $table->dropColumn('breadcrumb_text_en');
            }
            if (Schema::hasColumn('properties_page_settings', 'breadcrumb_text_id')) {
                $table->dropColumn('breadcrumb_text_id');
            }
            if (Schema::hasColumn('properties_page_settings', 'title_text_en')) {
                $table->dropColumn('title_text_en');
            }
            if (Schema::hasColumn('properties_page_settings', 'title_text_id')) {
                $table->dropColumn('title_text_id');
            }
        });
    }
};




























