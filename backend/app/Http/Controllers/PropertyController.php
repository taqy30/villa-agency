<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\SharedDataTrait;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    use SharedDataTrait;

    /**
     * Display properties listing page
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $sharedData = $this->getSharedData();
        
        // Get PropertiesPageSetting with caching
        $propertySettings = \Illuminate\Support\Facades\Cache::remember('properties_page_setting', now()->addMinutes(60), function () {
            return \App\Models\PropertiesPageSetting::first();
        });
        
        // Resolve background image URL
        $bgImage = null;
        $blurValue = 0;
        if ($propertySettings && $propertySettings->page_background_image) {
            $bgImage = \App\Helpers\ImageHelper::resolveStorageUrl(
                $propertySettings->page_background_image,
                asset('assets/images/page-heading-bg.jpg')
            );
            $blurValue = $propertySettings->page_background_blur ?? 0;
        }
        
        // Use pagination with caching for first page only
        $page = request()->get('page', 1);
        $cacheKey = "properties_list_page_{$page}";
        
        $properties = \Illuminate\Support\Facades\Cache::remember($cacheKey, now()->addMinutes(15), function () {
            return Property::latest()->paginate(12);
        });
        
        return view('properties', array_merge(compact('properties', 'propertySettings', 'bgImage', 'blurValue'), $sharedData));
    }

    /**
     * Display property details page (with query parameters)
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function details(Request $request)
    {
        // Get all properties for navigation with caching
        $allProperties = \Illuminate\Support\Facades\Cache::remember('property_navigation_list', now()->addMinutes(30), function () {
            return Property::select('id', 'title', 'slug', 'featured_image')
                ->latest()
                ->limit(20)
                ->get();
        });
        
        $property = $this->resolveProperty($request, $allProperties);
        
        if (!$property) {
            abort(404, 'No properties available');
        }
        
        // Get full property data with caching
        $propertyId = $property->id;
        $property = \Illuminate\Support\Facades\Cache::remember("property_detail_{$propertyId}", now()->addMinutes(30), function () use ($propertyId) {
            return Property::findOrFail($propertyId);
        });
        
        $sharedData = $this->getSharedData();
        
        return view('property-details', array_merge(
            compact('property', 'allProperties'),
            $sharedData
        ));
    }

    /**
     * Display single property by ID or slug
     * 
     * @param string|int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Get property with caching
        $property = \Illuminate\Support\Facades\Cache::remember("property_by_id_or_slug_{$id}", now()->addMinutes(30), function () use ($id) {
            return Property::where('id', $id)
                ->orWhere('slug', $id)
                ->firstOrFail();
        });
        
        // Get navigation properties with caching
        $allProperties = \Illuminate\Support\Facades\Cache::remember('property_navigation_list', now()->addMinutes(30), function () use ($property) {
            return Property::select('id', 'title', 'slug', 'featured_image')
                ->where('id', '!=', $property->id)
                ->latest()
                ->limit(20)
                ->get();
        });
        
        $sharedData = $this->getSharedData();
        
        return view('property-details', array_merge(
            compact('property', 'allProperties'),
            $sharedData
        ));
    }

    /**
     * Get property detail via API (for AJAX requests)
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function getPropertyDetail($id): JsonResponse
    {
        try {
            // Use caching for API requests too
            $property = \Illuminate\Support\Facades\Cache::remember("property_detail_{$id}", now()->addMinutes(30), function () use ($id) {
                return Property::findOrFail($id);
            });
            
            return response()->json([
                'success' => true,
                'property' => [
                    'id' => $property->id,
                    'title' => $property->title ?? '',
                    'type' => $property->type ?? '',
                    'status' => $property->status ?? '',
                    'location' => $property->location ?? '',
                    'description' => $property->description ?? '',
                    'detail' => $property->detail ?? '',
                    'area' => $property->area ?? null,
                    'bedrooms' => $property->bedrooms ?? null,
                    'bathrooms' => $property->bathrooms ?? null,
                    'price' => $property->price ?? null,
                    'safety_status' => $property->safety_status ?? '24/7 Under Control',
                    'featured_image' => \App\Helpers\ImageHelper::resolveStorageUrl($property->featured_image),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Property tidak ditemukan',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Resolve property from request
     * 
     * @param Request $request
     * @param \Illuminate\Database\Eloquent\Collection $allProperties
     * @return Property|null
     */
    protected function resolveProperty(Request $request, $allProperties)
    {
        if ($request->has('id')) {
            // Try to find in already loaded collection first
            $property = $allProperties->firstWhere('id', $request->id);
            if ($property) {
                return $property;
            }
            // If not found, query database with caching
            return \Illuminate\Support\Facades\Cache::remember("property_detail_{$request->id}", now()->addMinutes(30), function () use ($request) {
                return Property::find($request->id);
            });
        }
        
        if ($request->has('slug')) {
            // Try to find in already loaded collection first
            $property = $allProperties->firstWhere('slug', $request->slug);
            if ($property) {
                return $property;
            }
            // If not found, query database with caching
            return \Illuminate\Support\Facades\Cache::remember("property_by_slug_{$request->slug}", now()->addMinutes(30), function () use ($request) {
                return Property::where('slug', $request->slug)->first();
            });
        }
        
        // Default to first property from collection (already loaded)
        return $allProperties->first();
    }

    /**
     * Resolve image URL from path
     * 
     * @param string|null $path
     * @return string
     */
    protected function resolveImageUrl(?string $path): string
    {
        if (!$path) {
            return asset('assets/images/single-property.jpg');
        }
        
        // Check if it's already a full URL
        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }
        
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        $cleanPath = preg_replace('#^(?:storage|public)/#', '', $cleanPath);
        
        if (Storage::disk('public')->exists($cleanPath)) {
            return Storage::disk('public')->url($cleanPath);
        }
        
        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }
        
        // Try to return the URL anyway
        return Storage::disk('public')->url($cleanPath);
    }
}





