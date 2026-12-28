<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'manufacturer_id',
        'brand_id',
        'product_code',
        'barcode',
        'name',
        'slug',
        'generic_name',
        'strength',
        'dosage_form',
        'packaging_unit',
        'image_path',
        'description',
        'composition',
        'storage_instructions',
        'prescription_required',
        'is_publicly_visible',
        'is_published',
        'is_featured',
        'show_quantity_publicly',
        'show_mrp_publicly',
        'show_selling_price_publicly',
        'show_ptc_publicly',
        'show_ptr_publicly',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prescription_required' => 'boolean',
            'is_publicly_visible' => 'boolean',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'show_quantity_publicly' => 'boolean',
            'show_mrp_publicly' => 'boolean',
            'show_selling_price_publicly' => 'boolean',
            'show_ptc_publicly' => 'boolean',
            'show_ptr_publicly' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MedicineCategory::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(MedicineSubcategory::class, 'subcategory_id');
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function stock(): HasOne
    {
        return $this->hasOne(MedicineStock::class);
    }

    public function price(): HasOne
    {
        return $this->hasOne(MedicinePrice::class);
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class)->latest('transacted_at');
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(MedicinePriceHistory::class)->latest('changed_at');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePublicCatalog(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where('is_publicly_visible', true);
    }
}
