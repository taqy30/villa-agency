<?php

namespace App\Models;

use App\Services\TranslationService;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use LogsActivity;
    
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'featured_image',
        'author',
        'published_at',
        'is_published',
        'views',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_published' => 'boolean',
        'views' => 'integer',
    ];

    /**
     * Get localized text based on current locale
     * Auto-translate on-the-fly untuk bahasa lain
     * 
     * @param string $field Field name (e.g., 'title', 'description', 'content')
     * @param mixed $fallback Fallback value if no localized text found
     * @return mixed
     */
    public function getLocalizedText($field, $fallback = null)
    {
        $locale = app()->getLocale();
        $value = $this->getAttribute($field);
        
        // Jika tidak ada value, return fallback
        if (empty($value) || trim($value) === '') {
            return $fallback;
        }
        
        // Jika locale adalah Indonesia, kembalikan value asli
        if ($locale === 'id') {
            return $value;
        }
        
        // Jika locale bukan Indonesia, translate on-the-fly
        try {
            $translationService = app(TranslationService::class);
            $translated = $translationService->translate($value, $locale);
            
            // Jika translate berhasil dan berbeda, return translated
            if ($translated && trim($translated) !== '' && strtolower(trim($translated)) !== strtolower(trim($value))) {
                return $translated;
            }
            
            // Jika translate gagal atau sama, return original
            return $value;
        } catch (\Exception $e) {
            // Jika error, return original
            \Log::warning('Translation failed for field: ' . $field, ['error' => $e->getMessage()]);
            return $value;
        }
    }
    
    /**
     * Alias untuk getLocalizedText - untuk kompatibilitas
     */
    public function getTranslated(string $field, $fallback = null)
    {
        return $this->getLocalizedText($field, $fallback);
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }
        });

        static::updating(function ($news) {
            if ($news->isDirty('title') && empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }
        });
    }

    /**
     * Get the route key for the model
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Increment views count
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Get all comments for this news
     */
    public function comments()
    {
        return $this->hasMany(Comment::class)->where('is_approved', true)->orderBy('created_at', 'desc');
    }

    /**
     * Get all likes for this news
     */
    public function likes()
    {
        return $this->hasMany(NewsLike::class);
    }

    /**
     * Get likes count
     */
    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    /**
     * Check if current user has liked this news
     */
    public function isLikedByUser($userId)
    {
        if (!$userId) {
            return false;
        }
        return $this->likes()->where('user_id', $userId)->exists();
    }
}
