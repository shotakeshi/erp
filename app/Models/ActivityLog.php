<?php

namespace App\Models;

use App\Enums\ActivityAction;
use App\Enums\ActivityModule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Jenssegers\Agent\Agent;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'module',
        'subject_type',
        'subject_id',
        'properties',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'action' => ActivityAction::class,
        'module' => ActivityModule::class,
        'properties' => 'array',
    ];

    public function getAgentInfoAttribute(): array
    {
        if (!$this->user_agent) {
            return [];
        }

        $agent = new Agent;
        $agent->setUserAgent($this->user_agent);

        return [
            'browser' => $agent->browser(),
            'platform' => $agent->platform(),
            'device' => match (true) {
                $agent->isDesktop() => 'Desktop',
                $agent->isTablet() => 'Tablet',
                default => 'Mobile',
            },
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
