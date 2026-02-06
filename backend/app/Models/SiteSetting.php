<?php

namespace App\Models;

use App\Services\TranslationService;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use LogsActivity;
    protected $fillable = [
        'brand_type',
        'brand_text',
        'brand_logo_path',
        'topbar_items',
        'navbar_items',
        'carousel_slides',
        'featured_badge_id',
        'featured_title_id',
        'featured_image_path',
        'featured_icon_path',
        'featured_questions',
        'featured_info_items',
        'video_badge_id',
        'video_title_id',
        'video_thumbnail_path',
        'video_url',
        'fun_facts_items',
        'best_deal_badge_id',
        'best_deal_title_id',
        'best_deal_tabs',
        'safety_status',
    ];

    protected $casts = [
        'topbar_items' => 'array',
        'navbar_items' => 'array',
        'carousel_slides' => 'array',
        'featured_questions' => 'array',
        'featured_info_items' => 'array',
        'fun_facts_items' => 'array',
        'best_deal_tabs' => 'array',
    ];

    /**
     * Get localized text based on current locale
     * Hanya menggunakan field _id, auto-translate on-the-fly untuk bahasa lain
     * 
     * @param string $field Base field name (e.g., 'featured_badge' akan mencari 'featured_badge_id')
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

    /**
     * Get localized value from JSON array item
     * Hanya menggunakan field _id, auto-translate on-the-fly untuk bahasa lain
     * 
     * @param array $item Array item from JSON field
     * @param string $field Field name (e.g., 'category', 'headline', 'title')
     * @param mixed $fallback Fallback value
     * @return mixed
     */
    public function getLocalizedFromItem($item, $field, $fallback = null)
    {
        if (!is_array($item)) {
            return $fallback;
        }

        $locale = app()->getLocale();
        $idField = $field . '_id';
        $idValue = $item[$idField] ?? null;
        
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
}