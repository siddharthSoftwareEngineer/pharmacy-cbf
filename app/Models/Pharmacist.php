<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pharmacist extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pharmacy_profile_id',
        'full_name',
        'photo_path',
        'registration_number',
        'pharmacy_council_name',
        'qualification',
        'designation',
        'experience_years',
        'availability_schedule',
        'registration_valid_until',
        'validity_notes',
        'is_active',
        'is_publicly_visible',
        'display_order',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'registration_valid_until' => 'date',
            'is_active' => 'boolean',
            'is_publicly_visible' => 'boolean',
        ];
    }

    public function pharmacyProfile(): BelongsTo
    {
        return $this->belongsTo(PharmacyProfile::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('is_publicly_visible', true)
            ->orderBy('display_order');
    }
}
