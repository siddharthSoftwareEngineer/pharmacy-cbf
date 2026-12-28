<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id',
        'available_quantity',
        'low_stock_threshold',
        'stock_status',
        'batch_number',
        'expiry_date',
        'updated_by',
        'last_stock_updated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'available_quantity' => 'integer',
            'low_stock_threshold' => 'integer',
            'expiry_date' => 'date',
            'last_stock_updated_at' => 'datetime',
        ];
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function resolveStatus(int $quantity, int $threshold): string
    {
        if ($quantity <= 0) {
            return 'out_of_stock';
        }

        if ($quantity <= $threshold) {
            return 'low_stock';
        }

        return 'in_stock';
    }
}
