<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryReviewLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_profile_id',
        'reviewed_by',
        'reviewed_at',
        'next_scheduled_review_at',
        'total_medicines_count',
        'available_count',
        'low_stock_count',
        'out_of_stock_count',
        'status',
        'remarks',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'next_scheduled_review_at' => 'datetime',
        ];
    }

    public function pharmacyProfile(): BelongsTo
    {
        return $this->belongsTo(PharmacyProfile::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
