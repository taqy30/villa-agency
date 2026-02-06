<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menghapus semua field _en dari site_settings karena tidak digunakan lagi.
     * Sekarang hanya menggunakan field _id dengan auto-translate on-the-fly.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // List semua field _en yang mungkin ada
            $englishFields = [
                'featured_badge_en',
                'featured_title_en',
                'video_badge_en',
                'video_title_en',
                'best_deal_badge_en',
                'best_deal_title_en',
            ];
            
            foreach ($englishFields as $field) {
                if (Schema::hasColumn('site_settings', $field)) {
                    $table->dropColumn($field);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // Jika perlu rollback, tambahkan kembali field _en
            // Tapi karena kita tidak akan menggunakan field _en lagi, 
            // kita tidak perlu implement down() method
        });
    }
};
