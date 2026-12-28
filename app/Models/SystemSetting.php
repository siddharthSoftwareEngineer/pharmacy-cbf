<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'group',
        'value',
        'is_encrypted',
        'type',
        'label',
        'description',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('system_settings_map', 3600, function (): array {
            return self::query()->get()->keyBy('key')->map(function (self $item): ?string {
                if ($item->is_encrypted && filled($item->value)) {
                    try {
                        return Crypt::decryptString($item->value);
                    } catch (\Throwable) {
                        return $item->value;
                    }
                }

                return $item->value;
            })->toArray();
        });

        return $settings[$key] ?? $default;
    }

    public static function clearCache(): void
    {
        Cache::forget('system_settings_map');
    }
}
