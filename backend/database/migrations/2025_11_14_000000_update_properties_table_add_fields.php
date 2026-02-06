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
        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'title')) {
                $table->string('title')->after('id');
            }
            if (!Schema::hasColumn('properties', 'slug')) {
                $table->string('slug')->unique();
            }
            if (!Schema::hasColumn('properties', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('properties', 'type')) {
                $table->string('type');
            }
            if (!Schema::hasColumn('properties', 'status')) {
                $table->string('status');
            }
            if (!Schema::hasColumn('properties', 'bedrooms')) {
                $table->unsignedInteger('bedrooms')->default(0);
            }
            if (!Schema::hasColumn('properties', 'bathrooms')) {
                $table->unsignedInteger('bathrooms')->default(0);
            }
            if (!Schema::hasColumn('properties', 'area')) {
                $table->unsignedInteger('area')->nullable();
            }
            if (!Schema::hasColumn('properties', 'price')) {
                $table->unsignedBigInteger('price')->default(0);
            }
            if (!Schema::hasColumn('properties', 'location')) {
                $table->string('location')->nullable();
            }
            if (!Schema::hasColumn('properties', 'featured_image')) {
                $table->string('featured_image')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $columns = [
                'title',
                'slug',
                'description',
                'type',
                'status',
                'bedrooms',
                'bathrooms',
                'area',
                'price',
                'location',
                'featured_image',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('properties', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};