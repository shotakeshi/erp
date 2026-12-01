@php
    use \Illuminate\Support\Str;
    $limit = $limit ?? 100;
    $isSplit = Str::length($text) > $limit;
@endphp

@if($isSplit)
    <p class="mb-0 font-12 text-muted collapse show {{ $key }}">
        {{ Str::limit($text, $limit) }}
        <button
            type="button"
            class="btn btn-link btn-sm p-0 font-12 align-baseline"
            data-toggle="collapse"
            data-target=".{{ $key }}"
        >
            {{ __('site.leave_applications.view_more') }}
        </button>
    </p>
    <p class="mb-0 font-12 text-muted text-break collapse {{ $key }}">
        {{ $text }}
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
    <p class="mb-0 font-12 text-muted text-break">{{ $text }}</p>
@endif
