<x-mail::message>
# {{ __('mail.account_activation.title', ['company' => __('mail.layout.company')]) }}

{{ __('mail.layout.greeting', ['name' => $name]) }}

{{ __('mail.account_activation.intro', ['app' => config('app.name')]) }}

<x-mail::panel>
{{ __('mail.account_activation.account_label') }}: **{{ $email }}**
</x-mail::panel>

{{ __('mail.account_activation.action_hint') }}

<x-mail::button :url="$url">
{{ __('mail.account_activation.button') }}
</x-mail::button>

@if ($expiresAt)
{{ __('mail.account_activation.expiry', ['time' => $expiresAt]) }}

@endif
{{ __('mail.account_activation.ignore') }}

{{ __('mail.layout.regards') }}<br>
{{ __('mail.layout.company') }}

<x-slot:subcopy>
{{ __('mail.layout.button_fallback', ['action' => __('mail.account_activation.button')]) }}
<span class="break-all">[{{ $url }}]({{ $url }})</span>
</x-slot:subcopy>
</x-mail::message>
