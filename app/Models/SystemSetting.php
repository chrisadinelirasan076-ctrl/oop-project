<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'description',
    ];

    /**
     * Retrieve a setting value by key with optional default fallback.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();

        if (!$setting || $setting->value === null) {
            return $default;
        }

        return match ($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting->value,
            'float' => (float) $setting->value,
            'json' => json_decode($setting->value, true),
            default => $setting->value,
        };
    }

    /**
     * Set or update a setting value.
     */
    public static function set(string $key, mixed $value, ?string $group = 'general', ?string $type = 'string', ?string $description = null): self
    {
        $stringVal = is_bool($value) ? ($value ? '1' : '0') : (string) $value;

        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $stringVal,
                'group' => $group ?? 'general',
                'type' => $type ?? 'string',
                'description' => $description,
            ]
        );
    }

    /**
     * Return all settings as key-value array.
     */
    public static function allAssoc(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}
