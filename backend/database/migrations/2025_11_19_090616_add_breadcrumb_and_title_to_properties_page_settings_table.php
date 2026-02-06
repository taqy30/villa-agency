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
            $table->string('breadcrumb_text')->nullable()->after('id')->default('Home / Properties')->comment('Text untuk breadcrumb (contoh: Home / Properties)');
            $table->string('title_text')->nullable()->after('breadcrumb_text')->default('Properties')->comment('Text untuk title utama (contoh: Properties)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties_page_settings', function (Blueprint $table) {
            $table->dropColumn(['breadcrumb_text', 'title_text']);
        });
    }
};
