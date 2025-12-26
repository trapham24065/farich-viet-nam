<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsCategory extends Model
{

    use HasFactory;

    protected $guarded = [];

    // 1 Danh mục tin có nhiều bài viết
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    protected static function booted()
    {
        static::creating(fn($cat) => $cat->slug = \Str::slug($cat->name));
        static::updating(fn($cat) => $cat->slug = \Str::slug($cat->name));
    }

}
