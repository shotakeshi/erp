@php
    $currentStatus = request('status');
    $tabs = ['' => __('site.leave_applications.all')] + \App\Enums\LeaveApplicationStatus::options();
@endphp

<ul class="nav nav-pills nav-border mb-3">
    @foreach($tabs as $value => $label)
        <li class="nav-item">
            <a href="{{ request()->fullUrlWithQuery(['status' => $value ?: null, 'page' => null]) }}"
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
</ul>
