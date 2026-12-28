<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicinePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id',
        'mrp',
        'ptr',
        'ptc',
        'selling_price',
        'gst_percentage',
        'pricing_notes',
        'show_mrp',
        'show_ptr',
        'show_ptc',
        'show_selling_price',
        'updated_by',
        'last_price_updated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mrp' => 'decimal:2',
            'ptr' => 'decimal:2',
            'ptc' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'gst_percentage' => 'decimal:2',
            'show_mrp' => 'boolean',
            'show_ptr' => 'boolean',
            'show_ptc' => 'boolean',
            'show_selling_price' => 'boolean',
            'last_price_updated_at' => 'datetime',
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
