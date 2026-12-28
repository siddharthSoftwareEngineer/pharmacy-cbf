<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PharmacyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_name',
        'registered_business_name',
        'pharmacy_type',
        'licence_holder_name',
        'logo_path',
        'favicon_path',
        'establishment_year',
        'tagline',
        'short_intro',
        'description',
        'mission',
        'vision',
        'achievements',
        'facilities',
        'address_line_1',
        'address_line_2',
        'city',
        'district',
        'state',
        'pin_code',
        'country',
        'contact_number',
        'alternate_contact_number',
        'email',
        'whatsapp_number',
        'google_maps_embed_url',
        'google_maps_link',
        'latitude',
        'longitude',
        'social_links',
        'last_inventory_updated_at',
        'last_inventory_reviewed_at',
        'next_inventory_review_at',
        'review_frequency_days',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'achievements' => 'array',
            'facilities' => 'array',
            'social_links' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'last_inventory_updated_at' => 'datetime',
            'last_inventory_reviewed_at' => 'datetime',
            'next_inventory_review_at' => 'datetime',
        ];
    }

    public function drugLicences(): HasMany
    {
        return $this->hasMany(DrugLicence::class);
    }

    public function pharmacists(): HasMany
    {
        return $this->hasMany(Pharmacist::class)->orderBy('display_order');
    }

    public function openingHours(): HasMany
    {
        return $this->hasMany(OpeningHour::class)->orderBy('day_of_week');
    }

    public function inventoryReviewLogs(): HasMany
    {
        return $this->hasMany(InventoryReviewLog::class)->latest('reviewed_at');
    }

    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->address_line_1,
            $this->address_line_2,
            $this->city,
            $this->district,
            $this->state.' - '.$this->pin_code,
            $this->country,
        ])->filter()->implode(', ');
    }
}
