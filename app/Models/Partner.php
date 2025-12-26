<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{

    use HasFactory;

    protected $guarded = [];

    // Accessor lấy ảnh full đường dẫn
    public function getImageUrlAttribute()
    {
        return asset('storage/'.$this->image);
    }

}
