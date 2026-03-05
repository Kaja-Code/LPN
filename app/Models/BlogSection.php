<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogSection extends Model
{
    protected $fillable = [
        'blog_id',
        'subtitle',
        'content',
        'image',
        'order',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
