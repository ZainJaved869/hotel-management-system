<?php
namespace App\Helpers;

use App\Models\Setting;

class SettingHelper
{
    public static function get($key, $default = null)
    {
        static $settings = null;
        if ($settings === null) {
            $settings = Setting::pluck('value', 'key')->toArray();
        }
        return $settings[$key] ?? $default;
    }
}