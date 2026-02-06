<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TranslationService;
use Illuminate\Http\JsonResponse;

class TranslationController extends Controller
{
    /**
     * Handle the translation request.
     *
     * @param Request $request
     * @param TranslationService $translationService
     * @return JsonResponse
     */
    public function translate(Request $request, TranslationService $translationService): JsonResponse
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'target_language' => 'required|string|in:en,id', // Ensure target is either 'en' or 'id'
            'source_language' => 'nullable|string|in:en,id', // Optional source language
        ]);

        \Log::info('🌐 Translation API request', [
            'text' => $validated['text'],
            'target' => $validated['target_language'],
            'source' => $validated['source_language'] ?? 'auto'
        ]);

        try {
            // Check if translation service is available
            if (!$translationService->isAvailable()) {
                \Log::warning('⚠️ Translation service not available');
                return response()->json([
                    'error' => 'Translation service is not available. Please check your Google Cloud Translate configuration.'
                ], 503);
            }

            $sourceLanguage = $validated['source_language'] ?? null;
            $translatedText = $translationService->translate(
                $validated['text'], 
                $validated['target_language'],
                $sourceLanguage
            );

            \Log::info('📝 Translation API response', [
                'original' => $validated['text'],
                'translated' => $translatedText,
                'success' => $translatedText !== null
            ]);

            if ($translatedText === null) {
                return response()->json([
                    'error' => 'Translation failed. Please check your API credentials and try again.'
                ], 500);
            }

            return response()->json(['translated_text' => $translatedText]);
        } catch (\Exception $e) {
            // Log the exception details for debugging
            \Log::error('❌ Translation API Error: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'trace' => substr($e->getTraceAsString(), 0, 500)
            ]);
            return response()->json([
                'error' => 'An unexpected error occurred during translation.'
            ], 500);
        }
    }
}
