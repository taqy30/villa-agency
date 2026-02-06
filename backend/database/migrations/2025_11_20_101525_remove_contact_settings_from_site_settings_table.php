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
            if (Schema::hasColumn('site_settings', 'contact_background_image')) {
                $table->dropColumn('contact_background_image');
            }
            if (Schema::hasColumn('site_settings', 'contact_maps_embed_url')) {
                $table->dropColumn('contact_maps_embed_url');
            }
            if (Schema::hasColumn('site_settings', 'contact_email_recipient')) {
                $table->dropColumn('contact_email_recipient');
            }
            if (Schema::hasColumn('site_settings', 'contact_phone')) {
                $table->dropColumn('contact_phone');
            }
            if (Schema::hasColumn('site_settings', 'contact_email')) {
                $table->dropColumn('contact_email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('site_settings', 'contact_background_image')) {
                $table->string('contact_background_image')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'contact_maps_embed_url')) {
                $table->text('contact_maps_embed_url')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'contact_email_recipient')) {
                $table->string('contact_email_recipient')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'contact_phone')) {
                $table->string('contact_phone')->nullable();
            }
            if (!Schema::hasColumn('site_settings', 'contact_email')) {
                $table->string('contact_email')->nullable();
            }
        });
    }
};
