@php
    use \Illuminate\Support\Str;
    $limit = $limit ?? 100;
    $isSplit = Str::length($text) > $limit;
@endphp

@if($isSplit)
    <p class="mb-0 text-break collapse show {{ $key }}">
        {{ __('site.leave_applications.reason') }} :
        <span class="text-muted">{{ Str::limit($text, $limit) }}</span>
        <button
            type="button"
            class="btn btn-link btn-sm p-0 font-12 align-baseline"
            data-toggle="collapse"
            data-target=".{{ $key }}"
        >
            {{ __('site.leave_applications.view_more') }}
        </button>
    </p>
    <p class="mb-0 text-break collapse {{ $key }}">
        {{ __('site.leave_applications.reason') }} :
        <span class="text-muted">{{ $text }}</span>
        <button
            type="button"
            class="btn btn-link btn-sm p-0 font-12 align-baseline"
            data-toggle="collapse"
            data-target=".{{ $key }}"
        >
            {{ __('site.leave_applications.view_less') }}
        </button>
    </p>
@else
    <p class="mb-0 text-break">
        {{ __('site.leave_applications.reason') }} :
        <span class="text-muted">{{ $text }}</span>
    </p>
@endif
