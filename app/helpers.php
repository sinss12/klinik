<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting($key = null, $value = null)
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                Setting::updateOrCreate(['key' => $k], ['value' => $v]);
            }
            return true;
        }

        if (!is_null($value)) {
            return Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return optional(Setting::where('key', $key)->first())->value;
    }
}
