<x-mail::message>
# {{ __('mail.password_reset.title') }}

{{ __('mail.layout.greeting', ['name' => $name]) }}

{{ __('mail.password_reset.intro', ['email' => $email, 'app' => config('app.name')]) }}

<x-mail::panel>
{{ __('mail.password_reset.password_label') }}: `{!! $password !!}`
</x-mail::panel>

<x-mail::button :url="$url">
{{ __('mail.password_reset.button') }}
</x-mail::button>

{{ __('mail.password_reset.change_notice') }}

{{ __('mail.password_reset.warning') }}

{{ __('mail.layout.regards') }}<br>
{{ __('mail.layout.company') }}
</x-mail::message>
