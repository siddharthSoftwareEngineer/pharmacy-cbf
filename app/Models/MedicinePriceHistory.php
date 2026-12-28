<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicinePriceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id',
        'previous_mrp',
        'updated_mrp',
        'previous_ptr',
        'updated_ptr',
        'previous_ptc',
        'updated_ptc',
        'previous_selling_price',
        'updated_selling_price',
        'change_reason',
        'updated_by',
        'changed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'previous_mrp' => 'decimal:2',
            'updated_mrp' => 'decimal:2',
            'previous_ptr' => 'decimal:2',
            'updated_ptr' => 'decimal:2',
            'previous_ptc' => 'decimal:2',
            'updated_ptc' => 'decimal:2',
            'previous_selling_price' => 'decimal:2',
            'updated_selling_price' => 'decimal:2',
            'changed_at' => 'datetime',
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
}
