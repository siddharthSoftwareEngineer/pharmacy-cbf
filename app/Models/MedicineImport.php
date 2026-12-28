<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'import_type',
        'file_name',
        'file_path',
        'total_rows',
        'processed_rows',
        'inserted_rows',
        'updated_rows',
        'failed_rows',
        'status',
        'column_mapping',
        'summary',
        'imported_by',
        'started_at',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'column_mapping' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function errors(): HasMany
    {
        return $this->hasMany(MedicineImportError::class);
    }

    public function importer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}
