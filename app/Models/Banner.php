<?php

namespace App\Models;

use App\Services\SiteDataService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge_text',
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'secondary_button_text',
        'secondary_button_url',
        'desktop_image_path',
        'mobile_image_path',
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

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('display_order');
    }

    public function resolvedButtonUrl(): string
    {
        return SiteDataService::resolveUrl($this->button_url, 'medicines.index');
    }

    public function resolvedSecondaryButtonUrl(): string
    {
        return SiteDataService::resolveUrl($this->secondary_button_url, 'contact');
    }
}
