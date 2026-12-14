<x-mail::message>
# {{ __('mail.password_reset_link.title') }}

{{ __('mail.layout.greeting', ['name' => $name]) }}

{{ __('mail.password_reset_link.intro', ['email' => $email, 'app' => config('app.name')]) }}

{{ __('mail.password_reset_link.action_hint') }}

<x-mail::button :url="$url">
{{ __('mail.password_reset_link.button') }}
</x-mail::button>

{{ __('mail.password_reset_link.expiry', ['minutes' => $expireMinutes]) }}

{{ __('mail.password_reset_link.ignore') }}

{{ __('mail.layout.regards') }}<br>
{{ __('mail.layout.company') }}

<x-slot:subcopy>
{{ __('mail.layout.button_fallback', ['action' => __('mail.password_reset_link.button')]) }}
<span class="break-all">[{{ $url }}]({{ $url }})</span>
</x-slot:subcopy>
</x-mail::message>
