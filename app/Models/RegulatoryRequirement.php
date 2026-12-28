<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RegulatoryRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'requirement_name',
        'category',
        'description',
        'applicability',
        'official_reference_url',
        'effective_date',
        'update_frequency_days',
        'is_mandatory',
        'is_active',
        'display_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
            'is_mandatory' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function complianceRecord(): HasOne
    {
        return $this->hasOne(ComplianceRecord::class);
    }
}
