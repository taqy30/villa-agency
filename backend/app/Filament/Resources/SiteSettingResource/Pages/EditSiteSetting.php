<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    /**
     * Kumpulan path file yang perlu dihapus setelah data tersimpan.
     * Kita hapus setelah save agar tidak kehilangan file jika proses simpan gagal.
     */
    protected array $filesToDelete = [];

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
        // Contoh: "carousel/slide1.jpg" atau "featured/image.jpg"
        // Pastikan tidak ada prefix yang tidak perlu
        return $path;
    }

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Increase execution time for translation process
        set_time_limit(120); // 2 minutes
        
        $record = $this->record;
        $existingSlides = $record?->carousel_slides ?? [];
        $existingInfoItems = $record?->featured_info_items ?? [];

        // Track penggantian logo & featured assets
        foreach (['brand_logo_path', 'featured_image_path', 'featured_icon_path'] as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }
            $incoming = $data[$field];
            $incoming = is_array($incoming) ? ($incoming[0] ?? null) : $incoming;
            $current = $record?->{$field};
            if (!blank($incoming) && !blank($current) && $incoming !== $current) {
                $this->filesToDelete[] = $current;
            }
        }

        // Normalize all image paths - ensure only relative paths are stored
        $imageFields = ['brand_logo_path', 'featured_image_path', 'featured_icon_path', 'video_thumbnail_path'];
        foreach ($imageFields as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }
            $originalValue = $data[$field];
            $value = $originalValue;
            
            // Handle array (multiple files - take first)
            if (is_array($value)) {
                $value = $value[0] ?? null;
            }
            
            // Normalize path if string
            if (is_string($value) && !blank($value)) {
                $value = $this->normalizeFilePath($value);
            }
            
            // Log untuk debugging
            if ($originalValue !== $value) {
                \Log::info("SiteSetting {$field} path normalization", [
                    'original' => $originalValue,
                    'normalized' => $value,
                ]);
            }
            
            // If empty after normalization, keep existing value (for edit)
            if (blank($value) && $record?->{$field}) {
                $value = $record->{$field};
            }
            
            $data[$field] = $value;
        }

        // Process carousel slides
        if (isset($data['carousel_slides']) && is_array($data['carousel_slides'])) {
            $filtered = [];
            foreach ($data['carousel_slides'] as $index => $slide) {
                if (empty($slide)) {
                    continue;
                }

                if (isset($slide['image_path'])) {
                    if (is_array($slide['image_path'])) {
                        $slide['image_path'] = $slide['image_path'][0] ?? null;
                    }
                    // Normalisasi path untuk memastikan hanya path relatif yang disimpan
                    if (is_string($slide['image_path'])) {
                        $slide['image_path'] = $this->normalizeFilePath($slide['image_path']);
                    }
                    if (blank($slide['image_path']) && isset($existingSlides[$index]['image_path'])) {
                        $slide['image_path'] = $existingSlides[$index]['image_path'];
                    } else {
                        // Jika ada file baru dan berbeda dari sebelumnya pada index yang sama, tandai file lama untuk dihapus
                        $old = $existingSlides[$index]['image_path'] ?? null;
                        $new = $slide['image_path'];
                        if (!blank($new) && !blank($old) && $new !== $old) {
                            $this->filesToDelete[] = $old;
                        }
                    }
                } elseif (isset($existingSlides[$index]['image_path'])) {
                    $slide['image_path'] = $existingSlides[$index]['image_path'];
                }

                // Check for _id fields, not legacy fields
                if (!empty($slide['image_path']) || !empty($slide['category_id']) || !empty($slide['headline_id'])) {
                    $filtered[] = $slide;
                }
            }
            // Hapus file lama untuk slide yang dihapus seluruhnya (index tidak ada lagi)
            foreach ($existingSlides as $idx => $oldSlide) {
                if (!isset($filtered[$idx]) && !blank($oldSlide['image_path'] ?? null)) {
                    $this->filesToDelete[] = $oldSlide['image_path'];
                }
            }
            $data['carousel_slides'] = $filtered;
        } else {
            $data['carousel_slides'] = [];
            // Semua slide dihapus -> tandai semua file lama untuk dihapus
            foreach ($existingSlides as $oldSlide) {
                if (!blank($oldSlide['image_path'] ?? null)) {
                    $this->filesToDelete[] = $oldSlide['image_path'];
                }
            }
        }

        // Featured accordion - filter by title_id and content_id (not title/content)
        if (isset($data['featured_questions']) && is_array($data['featured_questions'])) {
            $filtered = [];
            foreach ($data['featured_questions'] as $faq) {
                // Remove legacy fields
                unset($faq['title'], $faq['content']);
                
                // Keep items that have at least title_id or content_id
                if (!empty($faq['title_id']) || !empty($faq['content_id'])) {
                    $filtered[] = $faq;
                }
            }
            $data['featured_questions'] = array_values($filtered);
        } else {
            $data['featured_questions'] = [];
        }

        // Featured info items - filter by title_id and subtitle_id (not title/subtitle)
        if (isset($data['featured_info_items']) && is_array($data['featured_info_items'])) {
            $processed = [];
            foreach ($data['featured_info_items'] as $index => $item) {
                // Remove legacy fields
                unset($item['title'], $item['subtitle']);
                
                if (isset($item['icon_path'])) {
                    if (is_array($item['icon_path'])) {
                        $item['icon_path'] = $item['icon_path'][0] ?? null;
                    }
                    // Normalisasi path untuk memastikan hanya path relatif yang disimpan
                    if (is_string($item['icon_path'])) {
                        $item['icon_path'] = $this->normalizeFilePath($item['icon_path']);
                    }
                    $oldIcon = $existingInfoItems[$index]['icon_path'] ?? null;
                    if (!blank($item['icon_path']) && !blank($oldIcon) && $item['icon_path'] !== $oldIcon) {
                        $this->filesToDelete[] = $oldIcon;
                    }
                    if (blank($item['icon_path']) && $oldIcon) {
                        $item['icon_path'] = $oldIcon;
                    }
                } elseif (isset($existingInfoItems[$index]['icon_path'])) {
                    $item['icon_path'] = $existingInfoItems[$index]['icon_path'];
                }

                // Keep items that have at least title_id, subtitle_id, or icon_path
                if (!empty($item['title_id']) || !empty($item['subtitle_id']) || !empty($item['icon_path'])) {
                    $processed[] = $item;
                }
            }

            $data['featured_info_items'] = array_values($processed);

            $keptIcons = collect($processed)->pluck('icon_path')->filter()->all();
            foreach ($existingInfoItems as $old) {
                $oldIcon = $old['icon_path'] ?? null;
                if (!blank($oldIcon) && !in_array($oldIcon, $keptIcons, true)) {
                    $this->filesToDelete[] = $oldIcon;
                }
            }
        } else {
            $data['featured_info_items'] = [];
            foreach ($existingInfoItems as $old) {
                $oldIcon = $old['icon_path'] ?? null;
                if (!blank($oldIcon)) {
                    $this->filesToDelete[] = $oldIcon;
                }
            }
        }

        // Process topbar_items - ensure proper format, keep all items with label
        if (isset($data['topbar_items']) && is_array($data['topbar_items'])) {
            $filtered = [];
            foreach ($data['topbar_items'] as $item) {
                if (!empty($item['label'])) {
                    $filtered[] = $item;
                }
            }
            $data['topbar_items'] = $filtered;
        } else {
            $data['topbar_items'] = [];
        }

        // Process navbar_items - ensure proper format, keep all items with label and url
        if (isset($data['navbar_items']) && is_array($data['navbar_items'])) {
            $filtered = [];
            foreach ($data['navbar_items'] as $item) {
                if (!empty($item['label']) && !empty($item['url'])) {
                    $filtered[] = $item;
                }
            }
            $data['navbar_items'] = $filtered;
        } else {
            $data['navbar_items'] = [];
        }

        // Auto-translate _en fields if empty (translate from _id)
        $translationService = app(\App\Services\TranslationService::class);
        $fieldsToTranslate = [
            'featured_badge', 'featured_title',
            'video_badge', 'video_title',
            'best_deal_badge', 'best_deal_title',
        ];
        
        foreach ($fieldsToTranslate as $field) {
            $idField = $field . '_id';
            $enField = $field . '_en';
            
            $idValue = $data[$idField] ?? null;
            $enValue = $data[$enField] ?? null;
            
            // Auto-translate: If _id has value and _en is empty/null/whitespace, translate
            $idHasValue = !empty($idValue) && trim($idValue) !== '';
            $enIsEmpty = empty($enValue) || trim($enValue) === '' || $enValue === null;
            
            if ($idHasValue && $enIsEmpty) {
                try {
                    // Check cache first - if cached, no delay needed
                    $cacheKey = 'translation_id_en_' . md5($idValue);
                    $cached = \Cache::get($cacheKey);
                    
                    if ($cached !== null) {
                        // Use cached translation immediately (no delay, no API call)
                        $data[$enField] = trim($cached);
                    } else {
                        // Only delay for actual API calls to avoid rate limiting
                        usleep(200000); // 0.2 second delay (reduced further)
                        $translated = $translationService->translateToEnglish($idValue);
                        
                        if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($idValue))) {
                            $data[$enField] = trim($translated);
                        } else {
                            // If translation failed or returned same, use original as fallback
                            $data[$enField] = $idValue; // Fallback to Indonesian if translation fails
                        }
                    }
                } catch (\Exception $e) {
                    // If translation fails completely, use original as fallback
                    $data[$enField] = $idValue;
                }
            }
        }
        
        // Auto-translate carousel slides - translate _en fields if empty
        if (isset($data['carousel_slides']) && is_array($data['carousel_slides'])) {
            foreach ($data['carousel_slides'] as &$slide) {
                // Remove legacy fields (without _id or _en suffix)
                unset($slide['category'], $slide['headline']);
                
                    // Auto-translate category_en if empty
                    if (!empty($slide['category_id']) && (empty($slide['category_en']) || trim($slide['category_en']) === '')) {
                        try {
                            $cacheKey = 'translation_id_en_' . md5($slide['category_id']);
                            $cached = \Cache::get($cacheKey);
                            if ($cached !== null) {
                                $slide['category_en'] = trim($cached);
                            } else {
                                usleep(200000); // Only delay for API calls
                                $translated = $translationService->translateToEnglish($slide['category_id']);
                                if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($slide['category_id']))) {
                                    $slide['category_en'] = trim($translated);
                                } else {
                                    $slide['category_en'] = $slide['category_id']; // Fallback
                                }
                            }
                        } catch (\Exception $e) {
                            $slide['category_en'] = $slide['category_id']; // Fallback
                        }
                    }
                    
                    // Auto-translate headline_en if empty
                    if (!empty($slide['headline_id']) && (empty($slide['headline_en']) || trim($slide['headline_en']) === '')) {
                        try {
                            $cacheKey = 'translation_id_en_' . md5($slide['headline_id']);
                            $cached = \Cache::get($cacheKey);
                            if ($cached !== null) {
                                $slide['headline_en'] = trim($cached);
                            } else {
                                usleep(200000); // Only delay for API calls
                                $translated = $translationService->translateToEnglish($slide['headline_id']);
                                if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($slide['headline_id']))) {
                                    $slide['headline_en'] = trim($translated);
                                } else {
                                    $slide['headline_en'] = $slide['headline_id']; // Fallback
                                }
                            }
                        } catch (\Exception $e) {
                            $slide['headline_en'] = $slide['headline_id']; // Fallback
                        }
                    }
            }
            unset($slide);
        }
        
        // Auto-translate featured questions - translate _en fields if empty
        if (isset($data['featured_questions']) && is_array($data['featured_questions'])) {
            foreach ($data['featured_questions'] as &$faq) {
                // Remove legacy fields
                unset($faq['title'], $faq['content']);
                
                // Auto-translate title_en if empty
                if (!empty($faq['title_id']) && (empty($faq['title_en']) || trim($faq['title_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($faq['title_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $faq['title_en'] = trim($cached);
                        } else {
                            usleep(200000); // Reduced delay: 0.2 second
                            $translated = $translationService->translateToEnglish($faq['title_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($faq['title_id']))) {
                                $faq['title_en'] = trim($translated);
                            } else {
                                $faq['title_en'] = $faq['title_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $faq['title_en'] = $faq['title_id']; // Fallback
                    }
                }
                
                // Auto-translate content_en if empty
                if (!empty($faq['content_id']) && (empty($faq['content_en']) || trim($faq['content_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($faq['content_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $faq['content_en'] = trim($cached);
                        } else {
                            usleep(200000); // Reduced delay: 0.2 second
                            $translated = $translationService->translateToEnglish($faq['content_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($faq['content_id']))) {
                                $faq['content_en'] = trim($translated);
                            } else {
                                $faq['content_en'] = $faq['content_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $faq['content_en'] = $faq['content_id']; // Fallback
                    }
                }
            }
            unset($faq);
        }
        
        // Auto-translate featured info items - translate _en fields if empty
        if (isset($data['featured_info_items']) && is_array($data['featured_info_items'])) {
            foreach ($data['featured_info_items'] as &$info) {
                // Remove legacy fields
                unset($info['title'], $info['subtitle']);
                
                // Normalize icon_path if exists
                if (isset($info['icon_path'])) {
                    if (is_array($info['icon_path'])) {
                        $info['icon_path'] = $info['icon_path'][0] ?? null;
                    }
                    if (is_string($info['icon_path']) && !blank($info['icon_path'])) {
                        $info['icon_path'] = $this->normalizeFilePath($info['icon_path']);
                    }
                }
                
                // Auto-translate title_en if empty
                if (!empty($info['title_id']) && (empty($info['title_en']) || trim($info['title_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($info['title_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $info['title_en'] = trim($cached);
                        } else {
                            usleep(200000);
                            $translated = $translationService->translateToEnglish($info['title_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($info['title_id']))) {
                                $info['title_en'] = trim($translated);
                            } else {
                                $info['title_en'] = $info['title_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $info['title_en'] = $info['title_id']; // Fallback
                    }
                }
                
                // Auto-translate subtitle_en if empty
                if (!empty($info['subtitle_id']) && (empty($info['subtitle_en']) || trim($info['subtitle_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($info['subtitle_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $info['subtitle_en'] = trim($cached);
                        } else {
                            usleep(200000);
                            $translated = $translationService->translateToEnglish($info['subtitle_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($info['subtitle_id']))) {
                                $info['subtitle_en'] = trim($translated);
                            } else {
                                $info['subtitle_en'] = $info['subtitle_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $info['subtitle_en'] = $info['subtitle_id']; // Fallback
                    }
                }
            }
            unset($info);
        }
        
        // Auto-translate fun facts items - translate _en fields if empty
        if (isset($data['fun_facts_items']) && is_array($data['fun_facts_items'])) {
            foreach ($data['fun_facts_items'] as &$fact) {
                // Remove legacy fields
                unset($fact['title'], $fact['subtitle']);
                
                // Auto-translate title_en if empty
                if (!empty($fact['title_id']) && (empty($fact['title_en']) || trim($fact['title_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($fact['title_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $fact['title_en'] = trim($cached);
                        } else {
                            usleep(200000);
                            $translated = $translationService->translateToEnglish($fact['title_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($fact['title_id']))) {
                                $fact['title_en'] = trim($translated);
                            } else {
                                $fact['title_en'] = $fact['title_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $fact['title_en'] = $fact['title_id']; // Fallback
                    }
                }
                
                // Auto-translate subtitle_en if empty
                if (!empty($fact['subtitle_id']) && (empty($fact['subtitle_en']) || trim($fact['subtitle_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($fact['subtitle_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $fact['subtitle_en'] = trim($cached);
                        } else {
                            usleep(200000);
                            $translated = $translationService->translateToEnglish($fact['subtitle_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($fact['subtitle_id']))) {
                                $fact['subtitle_en'] = trim($translated);
                            } else {
                                $fact['subtitle_en'] = $fact['subtitle_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $fact['subtitle_en'] = $fact['subtitle_id']; // Fallback
                    }
                }
            }
            unset($fact);
        }
        
        // Auto-translate best deal tabs - translate _en fields if empty
        if (isset($data['best_deal_tabs']) && is_array($data['best_deal_tabs'])) {
            foreach ($data['best_deal_tabs'] as &$tab) {
                // Remove legacy fields
                unset($tab['tab_label'], $tab['info_title'], $tab['info_description']);
                
                // Normalize image_path if exists
                if (isset($tab['image_path'])) {
                    if (is_array($tab['image_path'])) {
                        $tab['image_path'] = $tab['image_path'][0] ?? null;
                    }
                    if (is_string($tab['image_path']) && !blank($tab['image_path'])) {
                        $tab['image_path'] = $this->normalizeFilePath($tab['image_path']);
                    }
                }
                
                // Auto-translate tab_label_en if empty
                if (!empty($tab['tab_label_id']) && (empty($tab['tab_label_en']) || trim($tab['tab_label_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($tab['tab_label_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $tab['tab_label_en'] = trim($cached);
                        } else {
                            usleep(200000);
                            $translated = $translationService->translateToEnglish($tab['tab_label_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($tab['tab_label_id']))) {
                                $tab['tab_label_en'] = trim($translated);
                            } else {
                                $tab['tab_label_en'] = $tab['tab_label_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $tab['tab_label_en'] = $tab['tab_label_id']; // Fallback
                    }
                }
                
                // Auto-translate info_title_en if empty
                if (!empty($tab['info_title_id']) && (empty($tab['info_title_en']) || trim($tab['info_title_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($tab['info_title_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $tab['info_title_en'] = trim($cached);
                        } else {
                            usleep(200000);
                            $translated = $translationService->translateToEnglish($tab['info_title_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($tab['info_title_id']))) {
                                $tab['info_title_en'] = trim($translated);
                            } else {
                                $tab['info_title_en'] = $tab['info_title_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $tab['info_title_en'] = $tab['info_title_id']; // Fallback
                    }
                }
                
                // Auto-translate info_description_en if empty
                if (!empty($tab['info_description_id']) && (empty($tab['info_description_en']) || trim($tab['info_description_en']) === '')) {
                    try {
                        $cacheKey = 'translation_id_en_' . md5($tab['info_description_id']);
                        $cached = \Cache::get($cacheKey);
                        if ($cached !== null) {
                            $tab['info_description_en'] = trim($cached);
                        } else {
                            usleep(200000);
                            $translated = $translationService->translateToEnglish($tab['info_description_id']);
                            if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($tab['info_description_id']))) {
                                $tab['info_description_en'] = trim($translated);
                            } else {
                                $tab['info_description_en'] = $tab['info_description_id']; // Fallback
                            }
                        }
                    } catch (\Exception $e) {
                        $tab['info_description_en'] = $tab['info_description_id']; // Fallback
                    }
                }
                
                // Auto-translate info_items label_en if empty
                if (isset($tab['info_items']) && is_array($tab['info_items'])) {
                    foreach ($tab['info_items'] as &$item) {
                        // Remove legacy field
                        unset($item['label']);
                        
                        // Auto-translate label_en if empty
                        if (!empty($item['label_id']) && (empty($item['label_en']) || trim($item['label_en']) === '')) {
                            try {
                                $cacheKey = 'translation_id_en_' . md5($item['label_id']);
                                $cached = \Cache::get($cacheKey);
                                if ($cached !== null) {
                                    $item['label_en'] = trim($cached);
                                } else {
                                    usleep(200000);
                                    $translated = $translationService->translateToEnglish($item['label_id']);
                                    if ($translated && !empty(trim($translated)) && strtolower(trim($translated)) !== strtolower(trim($item['label_id']))) {
                                        $item['label_en'] = trim($translated);
                                    } else {
                                        $item['label_en'] = $item['label_id']; // Fallback
                                    }
                                }
                            } catch (\Exception $e) {
                                $item['label_en'] = $item['label_id']; // Fallback
                            }
                        }
                    }
                    unset($item);
                }
            }
            unset($tab);
        }

        // Log final data for debugging
        \Log::info('Final data before save', [
            'featured_badge_id' => $data['featured_badge_id'] ?? null,
            'featured_badge_en' => $data['featured_badge_en'] ?? null,
            'featured_title_id' => $data['featured_title_id'] ?? null,
            'featured_title_en' => $data['featured_title_en'] ?? null,
        ]);
        
        return $data;
    }

    protected function afterSave(): void
    {
        // Clear cache to ensure fresh data is displayed
        \Illuminate\Support\Facades\Cache::forget('shared_data_id');
        \Illuminate\Support\Facades\Cache::forget('shared_data_en');
        \Illuminate\Support\Facades\Cache::forget('contact_setting');
        
        // Hapus file yang ditandai, jika masih ada di storage
        foreach (array_unique($this->filesToDelete) as $path) {
            $clean = ltrim(str_replace('\\', '/', $path), '/');
            // path di DB biasanya sudah relatif ke disk public
            if (Storage::disk('public')->exists($clean)) {
                Storage::disk('public')->delete($clean);
            }
        }
        $this->filesToDelete = [];
        
        // Clear cache after save to ensure fresh data
        \Illuminate\Support\Facades\Cache::forget('shared_data_id');
        \Illuminate\Support\Facades\Cache::forget('shared_data_en');
        \Illuminate\Support\Facades\Cache::forget('contact_setting');
        
        // Verify saved data
        $this->record->refresh();
        \Log::info('Data after save', [
            'featured_badge_id' => $this->record->featured_badge_id,
            'featured_badge_en' => $this->record->featured_badge_en,
            'featured_title_id' => $this->record->featured_title_id,
            'featured_title_en' => $this->record->featured_title_en,
        ]);
    }
}


