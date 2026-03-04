<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'title',
        'price',
        'negotiable',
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
        'display',
    ];

    protected $casts = [
        'images' => 'array',
        'display' => 'boolean',
        'negotiable' => 'boolean',
    ];
}
