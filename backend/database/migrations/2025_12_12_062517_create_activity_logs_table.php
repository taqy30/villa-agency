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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('action'); // 'created', 'updated', 'deleted'
            $table->string('model_type'); // Nama model (Property, SiteSetting, dll)
            $table->unsignedBigInteger('model_id')->nullable(); // ID dari model yang diubah
            $table->text('description')->nullable(); // Deskripsi aktivitas
            $table->string('ip_address', 45)->nullable(); // IP address user
            $table->text('user_agent')->nullable(); // User agent browser
            $table->json('old_values')->nullable(); // Nilai sebelum update (hanya untuk update)
            $table->json('new_values')->nullable(); // Nilai setelah update (hanya untuk update)
            $table->timestamps();
            
            $table->index(['model_type', 'model_id']);
            $table->index('user_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
