@php
    $isPendingMyApproval = request()->boolean('pending_my_approval');
    $currentStatus = $isPendingMyApproval ? null : (request('status') ?? '');
    $tabs = ['' => __('site.leave_applications.all')] + \App\Enums\LeaveApplicationStatus::options();
@endphp

<ul class="nav nav-pills nav-border mb-3">
    @foreach($tabs as $value => $label)
        <li class="nav-item">
            <a href="{{ request()->fullUrlWithQuery(['status' => $value ?: null, 'pending_my_approval' => null, 'page' => null]) }}"
                @class(['nav-link', 'active' => $currentStatus === $value])
                @if($currentStatus === $value)
                    aria-current="page"
                @endif
            >
                {{ $label }}
                <span class="text-muted">({{ $value === '' ? $statusCounts->sum() : $statusCounts->get($value, 0) }})</span>
            </a>
        </li>
    @endforeach
    <li class="nav-item">
        <a href="{{ request()->fullUrlWithQuery(['status' => null, 'pending_my_approval' => 1, 'page' => null]) }}"
            @class(['nav-link', 'active' => $isPendingMyApproval])
            @if($isPendingMyApproval)
                aria-current="page"
            @endif
        >
            {{ __('site.leave_applications.pending_my_approval') }}
            <span class="text-muted">({{ $pendingMyApprovalCount }})</span>
        </a>
    </li>
</ul>
