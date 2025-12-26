<?php

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('site_info')) {
    function site_info($key)
    {
        // Cache lại dữ liệu trong 60 phút để không phải query database liên tục
        $setting = Cache::remember('site_settings', 60, function () {
            return SystemSetting::first() ?? new SystemSetting();
        });

        return $setting->$key ?? '';
    }
}
