@php
    $pending = (float) $summary->pending_days;
    $rows = [
        'total' => (float) $summary->granted_days,
        'used' => abs((float) $summary->used_days),
        'pending' => $pending,
        'available' => round((float) $summary->remaining_days - $pending, 2),
    ];
@endphp

<p class="mb-1 font-weight-semibold">
    {{ $leaveType->name }}
    @unless($leaveType->is_active)
        <span class="badge badge-soft-dark ml-1">{{ __('site.leave_balances.inactive') }}</span>
    @endunless
    @if($summary->remaining_days === null)
        <span class="badge badge-soft-secondary ml-1">{{ __('site.leave_balances.not_granted') }}</span>
    @endif
</p>
<ul class="list-unstyled mb-0">
    @foreach($rows as $key => $days)
        <li class="d-flex justify-content-between text-nowrap">
            <span class="text-muted mr-4">{{ __("site.leave_balances.{$key}") }}</span>
            <span @class([
                'font-weight-semibold',
                'text-warning' => $key === 'pending' && $days > 0,
                'text-success' => $key === 'available' && $days > 0,
                'text-danger' => $key === 'available' && $days < 0,
            ])>{{ $days }}</span>
        </li>
    @endforeach
</ul>
