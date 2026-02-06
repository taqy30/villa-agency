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
        Schema::create('properties_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('breadcrumb_text')->nullable()->default('Home / Properties')->comment('Text untuk breadcrumb');
            $table->string('title_text')->nullable()->default('Properties')->comment('Text untuk title utama');
            $table->string('page_background_image')->nullable()->comment('Background image untuk halaman Properties listing');
            $table->integer('page_background_blur')->default(0)->comment('Blur intensity untuk background properties page (0-20px)');
            $table->timestamps();
        });

        // Copy data from first property if exists
        if (Schema::hasTable('properties')) {
            $firstProperty = \DB::table('properties')->first();
            if ($firstProperty && ($firstProperty->page_background_image || $firstProperty->page_background_blur)) {
                \DB::table('properties_page_settings')->insert([
                    'page_background_image' => $firstProperty->page_background_image ?? null,
                    'page_background_blur' => $firstProperty->page_background_blur ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties_page_settings');
    }
};
