<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    private const HIDDEN_KEYS = ['password', 'remember_token'];

    public static function log(string $action, string $module, ?Model $subject = null, array $old = [], array $new = [], ?string $description = null): void
    {
        $user = Auth::user();

        ActivityLog::create([
            'company_id' => $user?->company_id,
            'user_id' => $user?->id,
            'action' => $action,
            'module' => $module,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'old_values' => self::sanitize($old) ?: null,
            'new_values' => self::sanitize($new) ?: null,
            'ip_address' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 255),
            'created_at' => now(),
        ]);
    }

    private static function sanitize(array $values): array
    {
        return collect($values)->except(self::HIDDEN_KEYS)->toArray();
    }
}
