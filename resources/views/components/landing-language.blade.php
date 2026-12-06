@php($arabic = app()->isLocale('ar'))
<form method="POST" action="{{ route('home.language', $arabic ? 'en' : 'ar') }}" data-language-switch>
    @csrf
    <button class="preference-toggle" type="submit" role="switch" aria-checked="{{ $arabic ? 'true' : 'false' }}" aria-label="{{ __('Language') }} · العربية" title="{{ $arabic ? 'English' : 'العربية' }}">
        <x-landing-icon name="globe" />
    </button>
</form>
