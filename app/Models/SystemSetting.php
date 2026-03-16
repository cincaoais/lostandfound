<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key.
     */
    public static function get(string $key, $default = null)
    {
        return Cache::remember("system_setting.{$key}", 60, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("system_setting.{$key}");
    }

    /**
     * Check if mail testing mode is enabled.
     */
    public static function isMailTestingMode(): bool
    {
        return (bool) static::get('mail_testing_mode', false);
    }

    /**
     * Get the testing email address.
     */
    public static function getMailTestingEmail(): ?string
    {
        return static::get('mail_testing_email');
    }
}
