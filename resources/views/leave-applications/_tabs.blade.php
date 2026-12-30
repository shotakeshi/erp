@php
    $isPendingMyApproval = request()->boolean('pending_my_approval');
    $isMine = request()->boolean('mine');
    $currentStatus = ($isPendingMyApproval || $isMine) ? null : request('status');
    $tabs = \App\Enums\LeaveApplicationStatus::options();
@endphp

<ul class="nav nav-pills nav-border mb-3">
    @foreach($tabs as $value => $label)
        <li class="nav-item">
            <a href="{{ request()->fullUrlWithQuery(['status' => $value, 'pending_my_approval' => null, 'mine' => null, 'page' => null]) }}"
                @class(['nav-link', 'active' => $currentStatus === $value])
                @if($currentStatus === $value)
                    aria-current="page"
                @endif
            >
                {{ $label }}
                <span class="text-muted">({{ $statusCounts->get($value, 0) }})</span>
            </a>
        </li>
    @endforeach
    @can('leave_applications.approve')
        <li class="nav-item">
            <a href="{{ request()->fullUrlWithQuery(['status' => null, 'pending_my_approval' => 1, 'mine' => null, 'page' => null]) }}"
                @class(['nav-link', 'active' => $isPendingMyApproval])
                @if($isPendingMyApproval)
                    aria-current="page"
                @endif
            >
                {{ __('site.leave_applications.pending_my_approval') }}
                <span class="text-muted">({{ $pendingMyApprovalCount }})</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ request()->fullUrlWithQuery(['status' => null, 'pending_my_approval' => null, 'mine' => 1, 'page' => null]) }}"
                @class(['nav-link', 'active' => $isMine])
                @if($isMine)
                    aria-current="page"
                @endif
            >
                {{ __('site.leave_applications.mine') }}
                <span class="text-muted">({{ $mineCount }})</span>
            </a>
        </li>
    @endcan
</ul>
