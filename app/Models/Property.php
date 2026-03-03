<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'title',
        'price',
        'location_manual',
        'latitude',
        'longitude',
        'description',
        'beds',
        'baths',
        'sqft',
        'images',
        'type',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
    ];
}
