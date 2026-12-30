<div class="d-flex mb-3">
    <span class="avatar-box thumb-sm flex-shrink-0 mr-3">
        <span class="avatar-title rounded bg-soft-primary font-14">
            <i class="{{ $icon }}" aria-hidden="true"></i>
        </span>
    </span>
    <div class="align-self-center text-break">
        <span class="text-muted d-block">{{ $label }}</span>
        @if ($url ?? null)
            <a href="{{ $url }}" class="text-primary">{{ $value }}</a>
        @else
            <span class="text-dark">{{ $value ?? '-' }}</span>
        @endif
    </div>
</div>
