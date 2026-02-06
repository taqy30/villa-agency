<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menghapus semua field _en dari semua tabel karena tidak digunakan lagi.
     * Sekarang hanya menggunakan field _id dengan auto-translate on-the-fly.
     */
    public function up(): void
    {
        // Hapus field _en dari contact_settings
        if (Schema::hasTable('contact_settings')) {
            Schema::table('contact_settings', function (Blueprint $table) {
                $englishFields = [
                    'contact_badge_en',
                    'contact_title_en',
                    'contact_description_en',
                ];
                
                foreach ($englishFields as $field) {
                    if (Schema::hasColumn('contact_settings', $field)) {
                        $table->dropColumn($field);
                    }
                }
            });
        }
        
        // Hapus field _en dari properties_page_settings
        if (Schema::hasTable('properties_page_settings')) {
            Schema::table('properties_page_settings', function (Blueprint $table) {
                $englishFields = [
                    'breadcrumb_text_en',
                    'title_text_en',
                ];
                
                foreach ($englishFields as $field) {
                    if (Schema::hasColumn('properties_page_settings', $field)) {
                        $table->dropColumn($field);
                    }
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu implement rollback karena kita tidak akan menggunakan field _en lagi
    }
};

