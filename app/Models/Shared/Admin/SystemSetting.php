<?php

namespace App\Models\Shared\Admin;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $table    = 'system_settings';
    protected $fillable = ['key', 'value', 'group', 'label', 'type'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $row = static::where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::where('key', $key)->update(['value' => $value]);
    }

    public static function group(string $group): \Illuminate\Support\Collection
    {
        return static::where('group', $group)->get()->keyBy('key');
    }

    public static function saveGroup(string $group, array $data): void
    {
        foreach ($data as $key => $value) {
            static::where('key', $key)->where('group', $group)->update(['value' => $value ?? '']);
        }
    }
}
