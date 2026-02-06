<?php

namespace App\Filament\Resources\PropertiesPageSettingResource\Pages;

use App\Filament\Resources\PropertiesPageSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EditPropertiesPageSetting extends EditRecord
{
    protected static string $resource = PropertiesPageSettingResource::class;

    protected array $filesToDelete = [];

    /**
     * Normalisasi path file untuk memastikan hanya path relatif yang disimpan
     */
    protected function normalizeFilePath(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        // Jika sudah URL lengkap (http/https), ekstrak path relatifnya
        if (Str::startsWith($path, ['http://', 'https://'])) {
            $parsed = parse_url($path);
            $path = $parsed['path'] ?? '';
            $path = ltrim($path, '/');
            $path = preg_replace('#^storage/#', '', $path);
            return $path;
        }

        // Normalize path: remove backslashes, leading slashes
        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');
        
        // Hapus prefix storage/ atau public/ jika ada
        $path = preg_replace('#^(?:storage|public)/#', '', $path);
        
        // Filament menyimpan path relatif ke disk public
        // Contoh: "properties-background/image.jpg"
        // Pastikan tidak ada prefix yang tidak perlu
        return $path;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->record;

        // Track file replacement
        if (isset($data['page_background_image'])) {
            $incoming = $data['page_background_image'];
            $incoming = is_array($incoming) ? ($incoming[0] ?? null) : $incoming;
            $current = $record?->page_background_image;
            if (!blank($incoming) && !blank($current) && $incoming !== $current) {
                $this->filesToDelete[] = $current;
            }
        }

        // Normalize page_background_image path
        if (isset($data['page_background_image'])) {
            $value = $data['page_background_image'];
            
            // Handle array (multiple files - take first)
            if (is_array($value)) {
                $value = $value[0] ?? null;
            }
            
            // Normalize path
            if (is_string($value) && !blank($value)) {
                $value = $this->normalizeFilePath($value);
            }
            
            // If empty after normalization, keep existing value (for edit)
            if (blank($value) && $record?->page_background_image) {
                $value = $record->page_background_image;
            }
            
            $data['page_background_image'] = $value;
        }

        $translationService = app(\App\Services\TranslationService::class);
        $fieldsToTranslate = [
            'breadcrumb_text', 'title_text',
        ];
        
        foreach ($fieldsToTranslate as $field) {
            $idField = $field . '_id';
            $enField = $field . '_en';
            
            $idValue = $data[$idField] ?? null;
            $enValue = $data[$enField] ?? null;
            
            $idHasValue = !empty($idValue) && trim($idValue) !== '';
            $enIsEmpty = empty($enValue) || trim($enValue) === '' || $enValue === null;
            
            if ($idHasValue && $enIsEmpty) {
                try {
                    $cacheKey = 'translation_id_en_' . md5($idValue);
                    $cached = \Cache::get($cacheKey);
                    if ($cached !== null) {
                        $data[$enField] = trim($cached);
                    } else {
                        usleep(200000);
                        $translated = $translationService->translateToEnglish($idValue);
                        if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($idValue))) {
                            $data[$enField] = trim($translated);
                            \Cache::put($cacheKey, $data[$enField], now()->addDays(30));
                        } else {
                            $data[$enField] = $idValue;
                        }
                    }
                } catch (\Exception $e) {
                    $data[$enField] = $idValue;
                }
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Delete old files
        foreach (array_unique($this->filesToDelete) as $path) {
            $clean = ltrim(str_replace('\\', '/', $path), '/');
            if (Storage::disk('public')->exists($clean)) {
                Storage::disk('public')->delete($clean);
            }
        }
        $this->filesToDelete = [];
        
        // Clear cache after save to ensure fresh data
        \Illuminate\Support\Facades\Cache::forget('shared_data_id');
        \Illuminate\Support\Facades\Cache::forget('shared_data_en');
    }
}
