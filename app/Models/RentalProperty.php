<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalProperty extends Model
{
    protected $table = 'rental_properties';

    protected $fillable = [
        'title',
        'location_manual',
        'latitude',
        'longitude',
        'description',
        'beds',
        'baths',
        'sqft',
        'images',
        'type',
        'rent_price',
        'negotiable',
        'advance_amount',
        'rent_years',
        'status',
        'display',
    ];

    protected $casts = [
        'images'  => 'array',
        'display' => 'boolean',
        'negotiable' => 'boolean',
    ];
}
