<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Get locale from session, fallback to config
        $locale = Session::get('locale', config('app.locale', 'id'));
        
        // Ensure locale is valid
        if (!in_array($locale, ['en', 'id'])) {
            $locale = config('app.locale', 'id');
        }
        
        // Set locale for this request
        App::setLocale($locale);
        
        // Set Carbon locale to match app locale
        // Map 'id' to 'id_ID' (Indonesian) and 'en' to 'en' (English)
        $carbonLocale = $locale === 'id' ? 'id_ID' : 'en';
        try {
            Carbon::setLocale($carbonLocale);
        } catch (\Exception $e) {
            // If locale not available, try alternative
            try {
                $carbonLocale = $locale === 'id' ? 'id' : 'en';
                Carbon::setLocale($carbonLocale);
            } catch (\Exception $e2) {
                // Final fallback to English
                Carbon::setLocale('en');
            }
        }
        
        // Always log locale for debugging (can be removed later)
        \Log::info('SetLocale Middleware', [
            'session_locale' => Session::get('locale'),
            'app_locale' => App::getLocale(),
            'carbon_locale' => Carbon::getLocale(),
            'config_locale' => config('app.locale'),
            'final_locale' => $locale,
            'url' => $request->url()
        ]);
        
        return $next($request);
    }
}

