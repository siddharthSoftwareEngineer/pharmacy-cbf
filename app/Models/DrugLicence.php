<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DrugLicence extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pharmacy_profile_id',
        'licence_type',
        'form_code',
        'licence_number',
        'licence_holder_name',
        'issuing_authority',
        'licensed_premises_address',
        'issue_date',
        'valid_from',
        'valid_until',
        'validity_notes',
        'original_document_path',
        'redacted_certificate_path',
        'is_redacted_approved',
        'is_mandatory_disclosure',
        'is_publicly_visible',
        'renewal_reminder_days',
        'status',
        'notes',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'is_redacted_approved' => 'boolean',
            'is_mandatory_disclosure' => 'boolean',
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
        return $query->where('is_publicly_visible', true)
            ->where('status', '!=', 'archived');
    }
}
