<?php

namespace App\Filament\Resources\ContactSettingResource\Pages;

use App\Filament\Resources\ContactSettingResource;
use App\Services\TranslationService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditContactSetting extends EditRecord
{
    protected static string $resource = ContactSettingResource::class;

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
        // Contoh: "contact/background.jpg"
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
        // Normalize contact_background_image path
        if (isset($data['contact_background_image'])) {
            // Handle array (multiple files - take first)
            if (is_array($data['contact_background_image'])) {
                $path = $data['contact_background_image'][0] ?? null;
                $data['contact_background_image'] = $this->normalizeFilePath($path);
            } 
            // Handle string
            elseif (is_string($data['contact_background_image'])) {
                $data['contact_background_image'] = $this->normalizeFilePath($data['contact_background_image']);
            }
            
            // If empty after normalization, keep existing value (for edit)
            if (blank($data['contact_background_image']) && $this->record?->contact_background_image) {
                $data['contact_background_image'] = $this->record->contact_background_image;
            }
        }

        // Translation
        $translationService = app(\App\Services\TranslationService::class);
        $fieldsToTranslate = [
            'contact_badge', 'contact_title', 'contact_description',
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
        // Clear cache after save to ensure fresh data
        \Illuminate\Support\Facades\Cache::forget('contact_setting');
        \Illuminate\Support\Facades\Cache::forget('shared_data_id');
        \Illuminate\Support\Facades\Cache::forget('shared_data_en');
    }
}
