<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Resolve storage URL from path stored in database
     * Handles various path formats from Filament FileUpload
     * 
     * @param string|null $path Path from database
     * @param string|null $fallback Fallback URL if path is empty or file not found
     * @return string
     */
    public static function resolveStorageUrl(?string $path, ?string $fallback = null): string
    {
        // Return fallback if path is empty
        if (blank($path)) {
            return $fallback ?? asset('assets/images/default.jpg');
        }

        // If already a full URL, return as is
        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        // Normalize path: remove backslashes, leading slashes, and prefixes
        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');
        
        // Remove storage/ or public/ prefix if exists
        $normalizedPath = preg_replace('#^(?:storage|public)/#', '', $normalizedPath);
        
        // Optimize: Generate URL directly without checking file existence
        // File existence check is slow and not necessary for URL generation
        // Laravel Storage will handle 404 if file doesn't exist
        $urlPath = $normalizedPath ?: ltrim(str_replace('\\', '/', $path), '/');
        $urlPath = preg_replace('#^(?:storage|public)/#', '', $urlPath);
        
        // Generate URL directly - much faster than checking file existence
        $generatedUrl = Storage::disk('public')->url($urlPath);
        
        // Return generated URL, or fallback if URL is empty
        return $generatedUrl ?: ($fallback ?? asset('assets/images/default.jpg'));
    }
}

