<?php

namespace App\Models;

use App\Services\TranslationService;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use LogsActivity;
    protected $fillable = [
        'contact_badge_id',
        'contact_title_id',
        'contact_description_id',
        'contact_background_image',
        'contact_maps_embed_url',
        'contact_email_recipient',
        'web3forms_access_key',
        'recaptcha_site_key',
        'recaptcha_secret_key',
        'contact_phone',
        'contact_email',
    ];

    /**
     * Get localized text based on current locale
     * Hanya menggunakan field _id, auto-translate on-the-fly untuk bahasa lain
     * 
     * @param string $field Base field name (e.g., 'contact_badge' akan mencari 'contact_badge_id')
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
