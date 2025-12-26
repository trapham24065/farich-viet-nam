<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{

    use HasFactory;

    protected $guarded = [];

    // Hàm lấy link Embed từ link Youtube bất kỳ
    public function getVideoEmbedAttribute()
    {
        if (!$this->video_url) {
            return '';
        }

        // Tách ID video từ URL (hỗ trợ cả link ngắn youtu.be và link dài)
        preg_match(
            '/(youtu\.be\/|youtube\.com\/(watch\?(.*&)?v=|(embed|v)\/))([^\?&"\'<>]+)/',
            $this->video_url,
            $match
        );

        if (isset($match[5])) {
            return 'https://www.youtube.com/embed/'.$match[5];
        }

        return $this->video_url;
    }

}
