<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use LogsActivity;
    protected $fillable = [
        'title',
        'slug',
        'description',
        'detail',
        'type',
        'status',
        'bedrooms',
        'bathrooms',
        'area',
        'price',
        'location',
        'featured_image',
        'safety_status',
    ];
}
