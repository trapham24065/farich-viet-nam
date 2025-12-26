<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Recruitment extends Model
{

    use HasFactory;

    protected $guarded = [];

    protected $casts
        = [
            'deadline'  => 'date',
            'is_active' => 'boolean',
        ];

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
