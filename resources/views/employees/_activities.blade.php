@use('App\Enums\ActivityAction')

@php
    $formatValue = fn (mixed $value): string => match (true) {
        $value === null => '-',
        is_string($value) => $value,
        default => json_encode($value, JSON_UNESCAPED_UNICODE),
    };
@endphp

<div class="card">
    <div class="card-body">
        <h4 class="header-title mt-0 mb-3">{{ __('site.activity_logs.timeline') }}</h4>
        <div class="employee-activity-scroll">
            <div class="activity">
                @forelse ($activities as $log)
                    <div class="activity-info">
                        <div class="icon-info-activity">
                            <i class="mdi {{ $log->action->icon() }} {{ $log->action->iconClass() }}" aria-hidden="true"></i>
                        </div>
                        <div class="activity-info-text">
                            <div class="d-flex flex-wrap justify-content-between align-items-center">
                                <h6 class="m-0 mr-2">
                                    {{ $log->action->label() }}
                                    @if ($log->module)
                                        <strong>{{ $log->module->label() }}</strong>
                                    @endif
                                    @if ($log->subject_id)
                                        #{{ $log->subject_id }}
                                    @endif
                                </h6>
                                <span class="text-muted text-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <small class="text-muted d-block mt-1">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                            <small class="text-muted d-block mt-1">
                                @if ($log->agent_info)
                                    <i
                                        @class([
                                            'mdi',
                                            'mdi-cellphone' => $log->agent_info['device'] === 'Mobile',
                                            'mdi-laptop' => $log->agent_info['device'] !== 'Mobile',
                                        ])
                                        aria-hidden="true"
                                    ></i>
                                    {{ $log->agent_info['browser'] ?: '-' }}
                                    · {{ $log->agent_info['platform'] ?: '-' }}
                                    · {{ $log->agent_info['device'] }}
                                    ·
                                @endif
                                IP {{ $log->ip ?? '-' }}
                            </small>
                            @if ($log->action === ActivityAction::UPDATE && ! empty($log->properties['after']))
                                <div class="mt-3">
                                    @foreach ($log->properties['after'] as $field => $after)
                                        <div class="mb-1 text-break">
                                            <span class="text-muted">{{ $field }}:</span>
                                            <span class="text-danger">{{ $formatValue($log->properties['before'][$field] ?? null) }}</span>
                                            <i class="mdi mdi-arrow-right mx-1" aria-hidden="true"></i>
                                            <strong class="text-success">{{ $formatValue($after) }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="mdi mdi-history mdi-24px d-block mb-2" aria-hidden="true"></i>
                        {{ __('site.activity_logs.no_activity') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
