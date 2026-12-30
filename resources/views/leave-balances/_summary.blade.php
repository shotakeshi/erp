@php
    $currentYearDays = (float) $summary->remaining_days;
    $carryForwardDays = (float) $summary->carry_forward_days;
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
<p class="mb-0 text-muted text-nowrap">
    <span class="font-weight-bold text-primary">{{ $currentYearDays + $carryForwardDays }}</span>
    {{ __('site.leave_balances.remaining_of_total', ['total' => (float) $summary->granted_days]) }}
</p>
<p class="mb-0 text-muted text-nowrap">
    {{ __('site.leave_balances.used') }} {{ abs((float) $summary->used_days) }}
</p>
@if($carryForwardDays > 0)
    <p class="mb-0 font-12 text-muted">
        {{ __('site.leave_balances.carry_forward_remaining', ['days' => $carryForwardDays]) }}
    </p>
    <p class="mb-0 font-12 text-muted">
        {{ __('site.leave_balances.current_year_remaining', ['days' => $currentYearDays]) }}
    </p>
@endif
