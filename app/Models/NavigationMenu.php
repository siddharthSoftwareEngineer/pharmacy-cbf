<?php

namespace App\Models;

use App\Services\SiteDataService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'location',
        'parent_id',
        'label',
        'url',
        'route_name',
        'target',
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('display_order');
    }

    public function scopeLocation(Builder $query, string $location): Builder
    {
        return $query->where('location', $location)
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('display_order');
    }

    public function resolvedUrl(): string
    {
        if ($this->route_name && app('router')->has($this->route_name)) {
            return route($this->route_name);
        }

        return filled($this->url) ? SiteDataService::resolveUrl($this->url) : '#';
    }
}
