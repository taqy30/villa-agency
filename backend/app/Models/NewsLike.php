<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsLike extends Model
{
    protected $fillable = [
        'news_id',
        'user_id',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the news that owns the like.
     */
    public function news()
    {
        return $this->belongsTo(News::class);
    }

    /**
     * Get the user that owns the like.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

