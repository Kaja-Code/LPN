<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Construction extends Model
{
    use HasFactory;

    protected $table = 'constructions';

    protected $fillable = [
        'title',
        'price',
        'location_manual',
        'latitude',
        'longitude',
        'description',
        'sqft',
        'images',
        'status',
        'display'
    ];

    protected $casts = [
        'images' => 'array',
        'display' => 'boolean',
    ];
}
