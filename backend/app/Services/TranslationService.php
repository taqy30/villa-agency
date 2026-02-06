<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TranslationService
{
    protected $translator = null;
    protected $useStichozaPackage = false;

    /**
     * The constructor initializes the translation service.
     * Uses Stichoza Google Translate package (100% GRATIS, tidak perlu API key).
     */
    public function __construct()
    {
        // Hanya menggunakan Stichoza Google Translate package (gratis, tidak perlu API)
        try {
            // Check if class exists first
            $className = 'Stichoza\GoogleTranslate\GoogleTranslate';
            
            if (!class_exists($className)) {
                // Try to manually require the file if autoload hasn't loaded it yet
                $vendorPath = __DIR__ . '/../../vendor/stichoza/google-translate-php/src/GoogleTranslate.php';
                if (file_exists($vendorPath)) {
                    require_once $vendorPath;
                } else {
                    // Try alternative path
                    $vendorPath = base_path('vendor/stichoza/google-translate-php/src/GoogleTranslate.php');
                    if (file_exists($vendorPath)) {
                        require_once $vendorPath;
                    }
                }
                
                // Check again
                if (!class_exists($className)) {
                    Log::error('Google Translate class not found even after manual require', [
                        'vendor_path' => $vendorPath,
                        'base_path' => base_path(),
                        'service_path' => __DIR__
                    ]);
                    throw new \RuntimeException('Google Translate package not found. Please run: composer require stichoza/google-translate-php && composer dump-autoload');
                }
            }
            
            // Langsung menggunakan fully qualified name
            $this->translator = new $className();
            
            // Set options untuk disable SSL verification (untuk development)
            // Di production, sebaiknya fix SSL certificate issue
            $this->translator->setOptions([
                'verify' => false, // Disable SSL verification untuk development
                'timeout' => 10,
                'connect_timeout' => 10,
            ]);
            
            $this->useStichozaPackage = true;
            Log::info('✅ Stichoza Google Translate package initialized successfully');
        } catch (\Error $e) {
            // Class not found error
            Log::error('❌ Google Translate class not found: ' . $e->getMessage());
            throw new \RuntimeException('Google Translate package not found. Please run: composer require stichoza/google-translate-php && composer dump-autoload');
        } catch (\Exception $e) {
            Log::error('❌ Stichoza Google Translate package initialization failed: ' . $e->getMessage());
            throw new \RuntimeException('Failed to initialize Google Translate package: ' . $e->getMessage() . '. Please ensure stichoza/google-translate-php is installed: composer require stichoza/google-translate-php');
        }
    }

    /**
     * Translate text to a specified target language.
     * Uses cache to avoid repeated API calls.
     * 
     * Jika target locale adalah 'id', kembalikan teks asli (tidak perlu translate).
     * Jika target locale adalah 'en', translate dari 'id' ke 'en' dengan caching.
     *
     * @param string|null $text The text to translate (dalam bahasa Indonesia).
     * @param string $targetLocale The target locale (e.g., 'en', 'id').
     * @return string|null Translated text or original text if target is 'id'.
     */
    public function translate(?string $text, string $targetLocale): ?string
    {
        if (empty($text) || trim($text) === '') {
            return $text;
        }

        $text = trim($text);

        // Jika locale sama dengan bahasa default admin (Indonesia), kembalikan aslinya
        if ($targetLocale === 'id') {
            return $text;
        }

        // Buat key cache unik berdasarkan teks dan tujuan bahasa
        $cacheKey = 'trans_' . $targetLocale . '_' . md5($text);

        // Cek cache dulu
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            Log::info('Translation from cache', [
                'text' => $text,
                'translated' => $cached,
                'locale' => $targetLocale
            ]);
            return $cached;
        }

        // Jika tidak ada di cache, translate
        try {
            // Hanya menggunakan Stichoza Google Translate package
            if ($this->useStichozaPackage && $this->translator) {
                Log::info('Translating text', [
                    'text' => $text,
                    'target_locale' => $targetLocale,
                    'translator_available' => true
                ]);
                
                // Set source ke 'id' dan target ke locale yang diminta
                // Jika target adalah 'en', source harus 'id'
                // Jika target adalah 'id', sudah return di awal
                $this->translator->setSource('id');
                $this->translator->setTarget($targetLocale);
                
                // Translate dengan timeout
                $translated = $this->translator->translate($text);
                
                Log::info('Translation result', [
                    'original' => $text,
                    'translated' => $translated,
                    'target_locale' => $targetLocale,
                    'is_same' => strtolower(trim($translated ?? '')) === strtolower(trim($text))
                ]);
                
                // Validasi hasil translation
                if ($translated && trim($translated) !== '') {
                    $translated = trim($translated);
                    
                    // Jika hasil sama dengan original, mungkin text sudah dalam bahasa target
                    // Tapi tetap simpan ke cache untuk menghindari call berulang
                    if (strtolower($translated) !== strtolower($text)) {
                        // Simpan ke cache
                        Cache::forever($cacheKey, $translated);
                        return $translated;
                    } else {
                        // Jika hasil sama, mungkin text sudah dalam bahasa target
                        // Tapi tetap simpan ke cache
                        Cache::forever($cacheKey, $translated);
                        Log::info('Translation returned same as original - text might already be in target language', [
                            'text' => $text,
                            'target_locale' => $targetLocale
                        ]);
                        return $translated;
                    }
                } else {
                    Log::warning('Translation returned empty', [
                        'original' => $text,
                        'translated' => $translated
                    ]);
                }
            } else {
                Log::warning('Translator not available', [
                    'useStichozaPackage' => $this->useStichozaPackage,
                    'translator' => $this->translator ? 'exists' : 'null'
                ]);
            }
            
            // Jika error atau hasil sama, kembalikan teks asli
            return $text;
        } catch (\Exception $e) {
            // Jika error (misal offline), kembalikan teks asli
            Log::error('Translation failed, returning original text', [
                'error' => $e->getMessage(),
                'text' => $text,
                'target_locale' => $targetLocale
            ]);
            return $text;
        }
    }

    /**
     * Translate using Stichoza Google Translate package (100% GRATIS, cepat, efisien)
     * Package: stichoza/google-translate-php
     */
    protected function translateWithStichoza(string $text, string $targetLanguage, ?string $sourceLanguage, string $cacheKey): ?string
    {
        try {
            $source = $sourceLanguage ?? ($targetLanguage === 'en' ? 'id' : 'en');
            
            // Set source and target language
            $this->translator->setSource($source);
            $this->translator->setTarget($targetLanguage);
            
            // Translate
            $translatedText = $this->translator->translate($text);
            
            Log::info('🔄 Stichoza translation', [
                'source' => $source,
                'target' => $targetLanguage,
                'original' => $text,
                'translated' => $translatedText
            ]);
            
            if ($translatedText && trim($translatedText) !== '' && strtolower(trim($translatedText)) !== strtolower($text)) {
                $translatedText = trim($translatedText);
                Cache::forever($cacheKey, $translatedText);
                return $translatedText;
            }
        } catch (\Exception $e) {
            Log::error('❌ Stichoza translation error: ' . $e->getMessage(), [
                'text' => $text,
                'source' => $sourceLanguage,
                'target' => $targetLanguage,
                'trace' => substr($e->getTraceAsString(), 0, 200)
            ]);
        }
        
        return null;
    }


    /**
     * Convenience method: translate given Indonesian text to English.
     *
     * @param string|null $text
     * @return string|null
     */
    public function translateToEnglish(?string $text): ?string
    {
        return $this->translate($text, 'en');
    }

    /**
     * Check if translation service is available.
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        // Check if Stichoza package is initialized
        return $this->useStichozaPackage && $this->translator !== null;
    }
}
