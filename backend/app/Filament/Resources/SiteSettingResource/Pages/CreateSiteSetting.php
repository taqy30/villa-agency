<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateSiteSetting extends CreateRecord
{
    protected static string $resource = SiteSettingResource::class;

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

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Set default brand_type jika belum ada
        $data['brand_type'] = $data['brand_type'] ?? 'text';

        foreach (['brand_logo_path', 'featured_image_path', 'featured_icon_path'] as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                $data[$field] = $data[$field][0] ?? null;
            }
            // Normalisasi path untuk memastikan hanya path relatif yang disimpan
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = $this->normalizeFilePath($data[$field]);
            }
        }

        // Normalise brand logo path
        if (isset($data['brand_logo_path']) && is_array($data['brand_logo_path'])) {
            $data['brand_logo_path'] = $data['brand_logo_path'][0] ?? null;
        }

        // Process carousel_slides - ensure image_path is string, not array
        if (isset($data['carousel_slides']) && is_array($data['carousel_slides'])) {
            $filtered = [];
            foreach ($data['carousel_slides'] as $slide) {
                // Skip completely empty slides
                if (empty($slide)) {
                    continue;
                }
                
                // Process image_path if exists
                if (isset($slide['image_path'])) {
                    // If it's an array (from FileUpload), take the first one
                    if (is_array($slide['image_path'])) {
                        $slide['image_path'] = !empty($slide['image_path']) ? $slide['image_path'][0] : null;
                    }
                    // Normalisasi path untuk memastikan hanya path relatif yang disimpan
                    if (is_string($slide['image_path'])) {
                        $slide['image_path'] = $this->normalizeFilePath($slide['image_path']);
                    }
                }
                
                // Keep slide if it has at least image_path, category, or headline
                if (!empty($slide['image_path']) || !empty($slide['category']) || !empty($slide['headline'])) {
                    $filtered[] = $slide;
                }
            }
            $data['carousel_slides'] = $filtered;
        } else {
            $data['carousel_slides'] = [];
        }

        if (isset($data['featured_questions']) && is_array($data['featured_questions'])) {
            // Remove legacy fields and filter by title_id and content_id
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

        if (isset($data['featured_info_items']) && is_array($data['featured_info_items'])) {
            $processed = [];
            foreach ($data['featured_info_items'] as $item) {
                // Remove legacy fields
                unset($item['title'], $item['subtitle']);
                
                if (isset($item['icon_path']) && is_array($item['icon_path'])) {
                    $item['icon_path'] = $item['icon_path'][0] ?? null;
                }
                // Normalisasi path untuk memastikan hanya path relatif yang disimpan
                if (isset($item['icon_path']) && is_string($item['icon_path'])) {
                    $item['icon_path'] = $this->normalizeFilePath($item['icon_path']);
                }
                // Keep items that have at least title_id, subtitle_id, or icon_path
                if (!empty($item['title_id']) || !empty($item['subtitle_id']) || !empty($item['icon_path'])) {
                    $processed[] = $item;
                }
            }
            $data['featured_info_items'] = array_values($processed);
        } else {
            $data['featured_info_items'] = [];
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

        return $data;
    }

    protected function afterCreate(): void
    {
        // Clear cache after create to ensure fresh data is displayed
        \Illuminate\Support\Facades\Cache::forget('shared_data_id');
        \Illuminate\Support\Facades\Cache::forget('shared_data_en');
        \Illuminate\Support\Facades\Cache::forget('contact_setting');
    }
}


