<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * @param  array<string, mixed>|null  $previousValues
     * @param  array<string, mixed>|null  $updatedValues
     */
    public function log(
        string $action,
        string $module,
        ?Model $subject = null,
        ?string $subjectLabel = null,
        ?array $previousValues = null,
        ?array $updatedValues = null,
    ): ActivityLog {
        $user = Auth::user();
        $request = request();

        return ActivityLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'action' => $action,
            'module' => $module,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'subject_label' => $subjectLabel,
            'previous_values' => $previousValues,
            'updated_values' => $updatedValues,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'performed_at' => now(),
        ]);
    }
}
