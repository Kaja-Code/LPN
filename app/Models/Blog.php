<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'images',
        'content',
        'display',
    ];

    protected $casts = [
        'images' => 'array',
        'display' => 'boolean',
    ];

    public function sections()
    {
        return $this->hasMany(BlogSection::class)->orderBy('order');
    }
}
