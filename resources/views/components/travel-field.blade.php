@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => null, 'required' => false])
@php
    $today = now('Asia/Amman')->toDateString();
    if (in_array($type, ['date', 'datetime-local']) && !str_contains($name, 'date_of_birth')) {
        $attributes = $attributes->merge(['min' => $type === 'date' ? $today : now('Asia/Amman')->format('Y-m-d\TH:i')]);
    } elseif ($type === 'date' && str_contains($name, 'date_of_birth')) {
        $attributes = $attributes->merge(['max' => $today]);
    }
@endphp
@if($type === 'password' && $options === null)
    @php($inputId = $attributes->get('id', $name))
    <div class="field">
        <label for="{{ $inputId }}">{{ __($label) }}</label>
        <div class="password-control" data-password-control>
            <input id="{{ $inputId }}" name="{{ $name }}" type="password" @required($required) {{ $attributes->except('id') }}>
            <button class="password-visibility" type="button" aria-controls="{{ $inputId }}" aria-label="{{ __('Show password') }}" aria-pressed="false" data-password-visibility hidden>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                    <circle cx="12" cy="12" r="2.5"/>
                    <path class="password-visibility-slash" d="m4 4 16 16"/>
                </svg>
            </button>
        </div>
        @if(isset($errors) && $errors->has($name))<small class="error">{{ $errors->first($name) }}</small>@endif
    </div>
    @once
        @push('framework-styles')
            <link rel="stylesheet" href="{{ asset('assets/password-visibility.css') }}">
            <script src="{{ asset('assets/password-visibility.js') }}" defer></script>
        @endpush
    @endonce
@else
<label class="field">
    <span>{{ __($label) }}</span>
    @if($options !== null)
        <select name="{{ $name }}" @required($required) {{ $attributes }}>
            @foreach($options as $key => $description)
                <option value="{{ $key }}" @selected((string) old($name, $value) === (string) $key)>{{ __($description) }}</option>
            @endforeach
        </select>
    @elseif($type === 'textarea')
        <textarea name="{{ $name }}" @required($required) {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @else
        <input name="{{ $name }}" type="{{ $type }}" @unless($type === 'password' || $type === 'file') value="{{ old($name, $value) }}" @endunless @required($required) {{ $attributes }}>
    @endif
    @if(isset($errors) && $errors->has($name))<small class="error">{{ $errors->first($name) }}</small>@endif
</label>
@endif
