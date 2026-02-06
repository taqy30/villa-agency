<?php

namespace App\Models;

use App\Services\TranslationService;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class PropertiesPageSetting extends Model
{
    use LogsActivity;
    protected $fillable = [
        'breadcrumb_text_id',
        'title_text_id',
        'page_background_image',
        'page_background_blur',
    ];

    /**
     * Get localized text based on current locale
     * Hanya menggunakan field _id, auto-translate on-the-fly untuk bahasa lain
     * 
     * @param string $field Base field name (e.g., 'breadcrumb_text' akan mencari 'breadcrumb_text_id')
     * @param mixed $fallback Fallback value if no localized text found
     * @return mixed
     */
    public function getLocalizedText($field, $fallback = null)
    {
        $locale = app()->getLocale();
        $idField = $field . '_id';
        $idValue = $this->getAttribute($idField);
        
        // Jika tidak ada value, return fallback
        if (empty($idValue) || trim($idValue) === '') {
            return $fallback;
        }
        
        // Jika locale adalah Indonesia, kembalikan value asli
        if ($locale === 'id') {
            return $idValue;
        }
        
        // Jika locale bukan Indonesia, translate on-the-fly
        try {
            $translationService = app(TranslationService::class);
            $translated = $translationService->translate($idValue, $locale);
            
            // Jika translate berhasil dan berbeda, return translated
            if ($translated && trim($translated) !== '' && strtolower(trim($translated)) !== strtolower(trim($idValue))) {
                return $translated;
            }
            
            // Jika translate gagal atau sama, return original
            return $idValue;
        } catch (\Exception $e) {
            // Jika error, return original
            \Log::warning('Translation failed for field: ' . $field, ['error' => $e->getMessage()]);
            return $idValue;
        }
    }
    
    /**
     * Alias untuk getLocalizedText - untuk kompatibilitas
     */
    public function getTranslated(string $field, $fallback = null)
    {
        return $this->getLocalizedText($field, $fallback);
    }
}
