<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\SharedDataTrait;
use App\Models\ContactSetting;
use App\Models\Property;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    use SharedDataTrait;

    /**
     * Display home page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get shared data (siteSetting, topbarItems, navbarItems)
        $sharedData = $this->getSharedData();
        $siteSetting = $sharedData['siteSetting'];
        
        // Get contact setting
        $contactSetting = $this->getContactSetting();
        
        // Get carousel slides
        $carouselSlides = $this->getCarouselSlides($siteSetting);
        
        // Get properties for home page (limit 6)
        $properties = $this->getProperties(6);
        
        $recaptchaSiteKey = $contactSetting?->recaptcha_site_key ?? null;
        
        return view('index', array_merge($sharedData, compact(
            'contactSetting',
            'carouselSlides',
            'properties',
            'recaptchaSiteKey'
        )));
    }

    /**
     * Get contact setting safely with caching
     * 
     * @return ContactSetting|null
     */
    protected function getContactSetting(): ?ContactSetting
    {
        return \Illuminate\Support\Facades\Cache::remember('contact_setting', now()->addMinutes(60), function () {
            try {
                return ContactSetting::first();
            } catch (\Exception $e) {
                Log::warning('Contact settings table not found', [
                    'error' => $e->getMessage()
                ]);
                return null;
            }
        });
    }

    /**
     * Get carousel slides from site setting
     * 
     * @param SiteSetting|null $siteSetting
     * @return array
     */
    protected function getCarouselSlides($siteSetting): array
    {
        if (!$siteSetting) {
            return [];
        }
        
        $carouselSlides = $this->decodeJsonField($siteSetting->carousel_slides);
        
        // Clean legacy fields and filter valid slides
        return array_values(array_filter($carouselSlides, function($slide) {
            // Clean legacy fields
            if (isset($slide['category']) && !isset($slide['category_id']) && !isset($slide['category_en'])) {
                unset($slide['category']);
            }
            if (isset($slide['headline']) && !isset($slide['headline_id']) && !isset($slide['headline_en'])) {
                unset($slide['headline']);
            }
            
            // Keep slides that have at least image_path, category_id, or headline_id
            return !empty($slide['image_path']) || 
                   !empty($slide['category_id']) || 
                   !empty($slide['headline_id']);
        }));
    }

    /**
     * Get properties safely with caching
     * 
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    protected function getProperties(int $limit = 6)
    {
        $cacheKey = "home_properties_{$limit}";
        
        return \Illuminate\Support\Facades\Cache::remember($cacheKey, now()->addMinutes(30), function () use ($limit) {
            try {
                // Get all fields - don't use select to ensure all fields are available
                return Property::latest()->limit($limit)->get();
            } catch (\Exception $e) {
                Log::warning('Properties table not found', [
                    'error' => $e->getMessage()
                ]);
                return collect([]);
            }
        });
    }
}






