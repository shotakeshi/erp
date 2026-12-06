<?php

namespace App\Helpers;

use App\Enums\ActivityAction;
use App\Enums\ActivityModule;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class ActivityLogHelper
{
    public static function log(
        ActivityAction $action,
        ActivityModule $module,
        ?Model $subject = null,
        array $properties = [],
        ?int $userId = null,
    ): void {
        try {
            ActivityLog::query()->create([
                'user_id' => $userId ?? auth()->id(),
                'action' => $action,
                'module' => $module,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'properties' => $properties ?: null,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
