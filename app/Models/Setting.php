<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key','value','type','description'];

    public static function get(string $key, $default = null)
    {
        $row = static::query()->where('key', $key)->first();
        if (!$row) return $default;
        return match ($row->type) {
            'int' => (int) $row->value,
            'decimal' => (float) $row->value,
            'bool' => filter_var($row->value, FILTER_VALIDATE_BOOL),
            'json' => json_decode($row->value, true),
            default => $row->value,
        };
    }

    public static function set(string $key, $value, string $type = 'string', ?string $description = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : (string) $value, 'type' => $type, 'description' => $description]
        );
    }
}
