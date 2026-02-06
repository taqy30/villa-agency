<?php

namespace App\Http\Controllers\Traits;

use App\Models\SiteSetting;
use App\Services\TranslationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

trait SharedDataTrait
{
    /**
     * Cache duration in minutes
     */
    protected int $cacheDuration = 60; // 1 hour

    /**
     * Get shared data (siteSetting, topbarItems, navbarItems) for views
     * 
     * @return array
     */
    protected function getSharedData(): array
    {
        $locale = app()->getLocale();
        $cacheKey = "shared_data_{$locale}";
        
        return Cache::remember($cacheKey, now()->addMinutes($this->cacheDuration), function () use ($locale) {
            // Get SiteSetting without cache to ensure fresh data
            $siteSetting = SiteSetting::first();
            
            $topbarItems = [];
            $navbarItems = [];
            
            if ($siteSetting) {
                // Ensure arrays are properly decoded - handle both JSON string and array
                $topbarItems = $this->decodeJsonField($siteSetting->topbar_items);
                $navbarItems = $this->decodeJsonField($siteSetting->navbar_items);
                
                // Filter out null values and ensure arrays
                $topbarItems = is_array($topbarItems) ? array_values(array_filter($topbarItems, fn($item) => !empty($item['label']))) : [];
                $navbarItems = is_array($navbarItems) ? array_values(array_filter($navbarItems, fn($item) => !empty($item['label']) && !empty($item['url']))) : [];
                
                // Translate navbar and topbar items based on current locale
                if ($locale !== 'id') {
                    $this->translateItems($topbarItems, $locale, 'topbar');
                    $this->translateItems($navbarItems, $locale, 'navbar');
                }
            }
            
            return compact('siteSetting', 'topbarItems', 'navbarItems');
        });
    }

    /**
     * Decode JSON field with proper fallback
     * 
     * @param mixed $field
     * @return array
     */
    protected function decodeJsonField($field): array
    {
        if (is_array($field)) {
            return $field;
        }
        
        if (is_string($field)) {
            $decoded = json_decode($field, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    /**
     * Translate items using TranslationService with caching
     * 
     * @param array $items
     * @param string $locale
     * @param string $type
     * @return void
     */
    protected function translateItems(array &$items, string $locale, string $type): void
    {
        try {
            $translationService = app(TranslationService::class);
            
            if (!$translationService || !$translationService->isAvailable()) {
                return; // Skip translation if service not available
            }
            
            // Translate items with caching
            $items = array_map(function($item) use ($translationService, $locale, $type) {
                if (isset($item['label']) && !empty($item['label'])) {
                    $original = $item['label'];
                    $cacheKey = "translation_{$locale}_" . md5($original);
                    
                    $translated = Cache::remember($cacheKey, now()->addDays(30), function () use ($translationService, $original, $locale) {
                        return $translationService->translate($original, $locale) ?: $original;
                    });
                    
                    $item['label'] = $translated;
                }
                return $item;
            }, $items);
            
        } catch (\Exception $e) {
            // Silently fail - use original text
            Log::debug("Translation error in {$type}", [
                'error' => $e->getMessage(),
                'locale' => $locale
            ]);
        }
    }
}

