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
        Schema::table('contact_settings', function (Blueprint $table) {
            // Add multilingual fields for contact_badge
            if (!Schema::hasColumn('contact_settings', 'contact_badge_en')) {
                $table->string('contact_badge_en')->nullable()->after('contact_badge');
            }
            if (!Schema::hasColumn('contact_settings', 'contact_badge_id')) {
                $table->string('contact_badge_id')->nullable()->after('contact_badge_en');
            }
            
            // Add multilingual fields for contact_title
            if (!Schema::hasColumn('contact_settings', 'contact_title_en')) {
                $table->string('contact_title_en')->nullable()->after('contact_title');
            }
            if (!Schema::hasColumn('contact_settings', 'contact_title_id')) {
                $table->string('contact_title_id')->nullable()->after('contact_title_en');
            }
            
            // Add multilingual fields for contact_description
            if (!Schema::hasColumn('contact_settings', 'contact_description_en')) {
                $table->text('contact_description_en')->nullable()->after('contact_description');
            }
            if (!Schema::hasColumn('contact_settings', 'contact_description_id')) {
                $table->text('contact_description_id')->nullable()->after('contact_description_en');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_settings', function (Blueprint $table) {
            if (Schema::hasColumn('contact_settings', 'contact_badge_en')) {
                $table->dropColumn('contact_badge_en');
            }
            if (Schema::hasColumn('contact_settings', 'contact_badge_id')) {
                $table->dropColumn('contact_badge_id');
            }
            if (Schema::hasColumn('contact_settings', 'contact_title_en')) {
                $table->dropColumn('contact_title_en');
            }
            if (Schema::hasColumn('contact_settings', 'contact_title_id')) {
                $table->dropColumn('contact_title_id');
            }
            if (Schema::hasColumn('contact_settings', 'contact_description_en')) {
                $table->dropColumn('contact_description_en');
            }
            if (Schema::hasColumn('contact_settings', 'contact_description_id')) {
                $table->dropColumn('contact_description_id');
            }
        });
    }
};




























