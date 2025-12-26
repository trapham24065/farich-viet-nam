<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    use HasFactory;

    protected $guarded = [];

    protected $casts
        = [
            'published_at' => 'date',
            'is_active'    => 'boolean',
        ];

    // Bài viết thuộc về 1 Danh mục tin
    public function category()
    {
        return $this->belongsTo(NewsCategory::class, 'news_category_id');
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/'.$this->image) : asset('images/no-image.png');
    }

    protected static function booted()
    {
        static::creating(fn($post) => $post->slug = \Str::slug($post->title));
        static::updating(fn($post) => $post->slug = \Str::slug($post->title));
    }

}
