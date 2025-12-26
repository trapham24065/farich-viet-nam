<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Project extends Model
{

    use HasFactory;

    // 1. Khai báo tên bảng rõ ràng (tránh lỗi nếu Laravel không tự đoán đúng số nhiều)
    protected $table = 'projects';

    protected $guarded = [];

    // 2. Ép kiểu dữ liệu
    protected $casts
        = [
            'year'    => 'integer',
            'gallery' => 'array',
            'status'  => 'boolean',
        ];

    // ==========================================
    // RELATIONSHIPS (QUAN HỆ)
    // ==========================================

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Dùng ở Controller: Project::recent()->get();
    public function scopeRecent($query, $limit = 6)
    {
        return $query->orderBy('created_at', 'desc')->take($limit);
    }

    // ==========================================
    // ACCESSORS (XỬ LÝ DỮ LIỆU KHI LẤY RA)
    // ==========================================

    /**
     * Tự động thêm đường dẫn đầy đủ cho ảnh đại diện.
     * Gọi ở view: $project->thumbnail_url
     */
    public function getThumbnailUrlAttribute()
    {
        // Giả sử cột trong DB tên là 'image'
        if ($this->image && file_exists(public_path('storage/'.$this->image))) {
            return asset('storage/'.$this->image);
        }

        // Ảnh mặc định nếu chưa upload
        return asset('frontend/images/no-image.jpg');
    }

    // ==========================================
    // BOOT METHODS (TỰ ĐỘNG HÓA)
    // ==========================================

    /**
     * Tự động tạo slug từ tên dự án khi tạo mới
     * Ví dụ: Tên "Xử lý nước thải Samsung" -> Slug "xu-ly-nuoc-thai-samsung"
     */
    protected static function booted()
    {
        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->name);
            }
        });

        static::updating(function ($project) {
            if ($project->isDirty('name') && empty($project->slug)) {
                $project->slug = Str::slug($project->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

}
