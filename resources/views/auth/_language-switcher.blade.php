<div class="text-center mt-3">
    @foreach(App\Enums\Language::cases() as $language)
        @php($isCurrentLanguage = app()->getLocale() === $language->value)
        <a
            @class(['mx-2 font-13', 'text-classic' => $isCurrentLanguage, 'text-black-50' => ! $isCurrentLanguage])
            href="{{ route('language.update', $language) }}"
            lang="{{ $language->value }}"
        >
            <img src="{{ asset('images/flags/'.$language->value.'.jpg') }}" class="mr-1" height="12" alt=""/>
            {{ $language->label() }}
        </a>
    @endforeach
</div>
