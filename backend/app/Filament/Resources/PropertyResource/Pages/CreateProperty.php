<?php

namespace App\Filament\Resources\PropertyResource\Pages;

use App\Filament\Resources\PropertyResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateProperty extends CreateRecord
{
    protected static string $resource = PropertyResource::class;

    protected function afterCreate(): void
    {
        // Clear cache after create to ensure fresh data
        \Illuminate\Support\Facades\Cache::forget('home_properties_6');
        \Illuminate\Support\Facades\Cache::forget('shared_data_id');
        \Illuminate\Support\Facades\Cache::forget('shared_data_en');
    }

    /**
     * Normalisasi path file untuk memastikan hanya path relatif yang disimpan, bukan URL lengkap
     */
    protected function normalizeFilePath(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        // Jika sudah URL lengkap (http/https), ekstrak path relatifnya
        if (Str::startsWith($path, ['http://', 'https://'])) {
            // Hapus domain dan ambil path setelah /storage/
            $parsed = parse_url($path);
            $path = $parsed['path'] ?? '';
            $path = ltrim($path, '/');
            // Hapus prefix 'storage/' jika ada
            $path = preg_replace('#^storage/#', '', $path);
            return $path;
        }

        // Normalize path: remove backslashes, leading slashes
        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');
        
        // Hapus prefix storage/ atau public/ jika ada
        $path = preg_replace('#^(?:storage|public)/#', '', $path);
        
        // Filament menyimpan path relatif ke disk public
        // Contoh: "properties/image.jpg" atau "featured/image.jpg"
        // Pastikan tidak ada prefix yang tidak perlu
        return $path;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Normalisasi path featured_image untuk memastikan hanya path relatif yang disimpan
        if (isset($data['featured_image'])) {
            // Handle array (multiple files - take first)
            if (is_array($data['featured_image'])) {
                $path = $data['featured_image'][0] ?? null;
                $data['featured_image'] = $this->normalizeFilePath($path);
            } 
            // Handle string
            elseif (is_string($data['featured_image'])) {
                $data['featured_image'] = $this->normalizeFilePath($data['featured_image']);
            }
        }

        return $data;
    }
}
