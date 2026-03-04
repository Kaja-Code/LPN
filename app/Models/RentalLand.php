<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalLand extends Model
{
    protected $table = 'rental_lands';

    protected $fillable = [
        'title',
        'rent_price',
        'negotiable',
        'advance_amount',
        'rent_years',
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
