<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{

    use HasFactory;

    protected $guarded = [];

    protected $casts
        = [
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
            'gallery'    => 'array', // Quan trọng
        ];

    // Accessor: Tự động lấy link ảnh đầy đủ
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->image && file_exists(public_path('storage/'.$this->image))) {
            return asset('storage/'.$this->image);
        }
        return asset('frontend/images/no-image.jpg');
    }

    // Tự động tạo slug khi tạo/sửa tên
    protected static function booted(): void
    {
        static::creating(static function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });

        static::updating(static function ($service) {
            if ($service->isDirty('name') && empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });
    }

}
