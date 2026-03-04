<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Land extends Model
{
    protected $table = 'lands';

    protected $fillable = [
        'title',
        'price',
        'negotiable',
        'location_manual',
        'latitude',
        'longitude',
        'description',
        'sqft',
        'images',
        'status',
        'display',
    ];

    protected $casts = [
        'images' => 'array',
        'display' => 'boolean',
        'negotiable' => 'boolean',
    ];
}
