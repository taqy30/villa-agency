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
            if (!Schema::hasColumn('site_settings', 'best_deal_badge')) {
                $table->string('best_deal_badge')->nullable()->after('fun_facts_items');
            }
            if (!Schema::hasColumn('site_settings', 'best_deal_title')) {
                $table->string('best_deal_title')->nullable()->after('best_deal_badge');
            }
            if (!Schema::hasColumn('site_settings', 'best_deal_tabs')) {
                $table->json('best_deal_tabs')->nullable()->after('best_deal_title');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (Schema::hasColumn('site_settings', 'best_deal_badge')) {
                $table->dropColumn('best_deal_badge');
            }
            if (Schema::hasColumn('site_settings', 'best_deal_title')) {
                $table->dropColumn('best_deal_title');
            }
            if (Schema::hasColumn('site_settings', 'best_deal_tabs')) {
                $table->dropColumn('best_deal_tabs');
            }
        });
    }
};
