@php
    $avatarColors = [
        'bg-soft-primary',
        'bg-soft-pink',
        'bg-soft-warning',
        'bg-soft-success',
        'bg-soft-info',
        'bg-soft-purple',
    ];
@endphp

@forelse($summaries as $summary)
    <div class="{{ $columnClass }}">
        <div class="card">
            <div class="card-body">
                <span class="avatar-box thumb-lg d-inline-block mb-3">
                    <span class="avatar-title rounded-circle font-18 {{ $avatarColors[$loop->index % count($avatarColors)] }}">
                        {{ $summary->code }}
                    </span>
                </span>
                @include('leave-balances._summary', [
                    'summary' => $summary,
                    'leaveType' => $summary,
                ])
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted">
                {{ __('site.leave_balances.no_leave_types') }}
            </div>
        </div>
    </div>
@endforelse
