<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpeningHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_profile_id',
        'day_of_week',
        'day_label',
        'open_time',
        'close_time',
        'break_start',
        'break_end',
        'is_closed',
        'is_24_hours',
        'notes',
        'display_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_closed' => 'boolean',
            'is_24_hours' => 'boolean',
        ];
    }

    public function pharmacyProfile(): BelongsTo
    {
        return $this->belongsTo(PharmacyProfile::class);
    }
}
