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
            if (!Schema::hasColumn('contact_settings', 'recaptcha_site_key')) {
                $table->string('recaptcha_site_key')->nullable()->after('formspree_endpoint');
            }
            if (!Schema::hasColumn('contact_settings', 'recaptcha_secret_key')) {
                $table->string('recaptcha_secret_key')->nullable()->after('recaptcha_site_key');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_settings', function (Blueprint $table) {
            if (Schema::hasColumn('contact_settings', 'recaptcha_secret_key')) {
                $table->dropColumn('recaptcha_secret_key');
            }
            if (Schema::hasColumn('contact_settings', 'recaptcha_site_key')) {
                $table->dropColumn('recaptcha_site_key');
            }
        });
    }
};
