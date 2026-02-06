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
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->string('contact_badge')->nullable()->default('| Contact Us');
            $table->string('contact_title')->nullable()->default('Get In Touch With Our Agents');
            $table->text('contact_description')->nullable();
            $table->string('contact_background_image')->nullable();
            $table->text('contact_maps_embed_url')->nullable();
            $table->string('contact_email_recipient')->nullable();
            $table->string('contact_phone')->nullable()->default('010-020-0340');
            $table->string('contact_email')->nullable()->default('info@villa.co');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
