@extends('layouts.app')

@section('title', __('Travel assistant'))
@section('body-class', 'assistant-page')

@push('framework-styles')
    <link rel="stylesheet" href="{{ asset('assets/assistant-page.css') }}">
@endpush

@section('content')
<div class="assistant-chat">
    <details class="panel assistant-history">
        <summary>{{ __('Conversation history') }}</summary>
        <ul>
            @forelse($conversations as $entry)
                <li><a href="{{ route('my.assistant.show', $entry->id) }}" @if(($activeConversation->id ?? null) === $entry->id) aria-current="page" @endif>
                    <span dir="auto">{{ $entry->title }}</span>
                    <small>{{ $entry->created_at?->format('d M, H:i') }}</small>
                </a></li>
            @empty
                <li>{{ __('No saved conversations.') }}</li>
            @endforelse
        </ul>
        {{ $conversations->links('super-admin.pagination') }}
    </details>
    <section class="panel assistant-room" aria-labelledby="assistant-title">
        <header class="assistant-room-header">
            <span class="assistant-room-icon"><x-landing-icon name="AI Conversations" /></span>
            <div class="assistant-room-identity">
                <h1 id="assistant-title">{{ __('Wijha AI') }}</h1>
                <p>{{ __('Travel assistant') }}</p>
            </div>
            <a class="assistant-new-chat" href="{{ route('my.assistant') }}">{{ __('+ New conversation') }}</a>
        </header>
        <div class="assistant-messages">
            @isset($transcript)
                <div class="assistant-message assistant-message-user">
                    <strong>{{ __('You') }}</strong>
                    <p dir="auto">{{ $transcript['message'] }}</p>
                </div>
            @endisset
            <div class="assistant-reply">
                <span class="assistant-room-icon"><x-landing-icon name="AI Conversations" /></span>
                <div class="assistant-message">
                    <strong>{{ __('Wijha AI') }}</strong>
                    @isset($transcript)
                    @foreach((array) $transcript['tips'] as $tip)
                        <p dir="auto">{{ $tip }}</p>
                    @endforeach
                    @else
                        <p>{{ __('Hi! Ask me for travel tips, help finding flights, or a comparison.') }}</p>
                    @endisset
                </div>
            </div>
            @isset($transcript)
                @include('customer.assistant.show')
            @endisset
        </div>
    @unless($available)
        <p class="notice">{{ __('AI integration is currently unavailable. You can still') }} <a href="{{ route('flights.search') }}">{{ __('search flights') }}</a> {{ __('and') }} <a href="{{ route('compare') }}">{{ __('compare flights') }}</a>.</p>
    @endunless
    <form method="POST" action="{{ route('my.assistant.store') }}" class="assistant-composer" data-assistant-composer>
        @csrf
        <fieldset @disabled(!$available)>
            <div class="assistant-modes" role="group" aria-label="{{ __('Assistant mode') }}">
                @foreach(['tips' => 'Travel tips', 'find' => 'Find flights', 'compare' => 'Compare flights'] as $value => $label)
                    <label><input type="radio" name="mode" value="{{ $value }}" @checked(old('mode', 'tips') === $value) required> <span>{{ __($label) }}</span></label>
                @endforeach
            </div>
            <details class="assistant-options" data-assistant-options="find"><summary>{{ __('Flight search filters') }}</summary>
                @include('flights.filters', ['optionalFilters' => true])
            </details>
            <details class="assistant-options" data-assistant-options="compare" @if(old('mode') === 'compare') open @endif><summary>{{ __('Select flights to compare') }}</summary>
                @foreach([0, 1, 2] as $index)
                    <label class="form-label" for="flight-{{ $index }}">{{ __('Flight') }} {{ $index + 1 }} @if($index === 2)(optional)@endif</label>
                    <select class="input-control mb-2" id="flight-{{ $index }}" name="flights[]">
                        <option value="">{{ __('Select a flight') }}</option>
                        @foreach($comparisonFlights ?? [] as $flight)
                            <option value="{{ $flight->id }}" @selected((string) old('flights.'.$index) === (string) $flight->id)>
                                {{ $flight->flight_number }} · {{ $flight->airline->name }} · {{ $flight->originAirport->code }} → {{ $flight->destinationAirport->code }} · {{ $flight->departure_at->format('d M, H:i') }}
                            </option>
                        @endforeach
                    </select>
                @endforeach
            </details>
            <div class="assistant-input">
                <label class="sr-only" for="message">{{ __('Travel question') }}</label>
                <textarea class="input-control" id="message" name="message" placeholder="{{ __('Ask about your trip…') }}" aria-describedby="assistant-privacy" maxlength="2000" rows="2" required>{{ old('message') }}</textarea>
                <button class="button" type="submit" aria-label="{{ __('Send message') }}" title="{{ __('Send message') }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M3.3 3.2a.8.8 0 0 0-1.1 1l3.5 7.8-3.5 7.8a.8.8 0 0 0 1.1 1l18.3-8.1a.8.8 0 0 0 0-1.4L3.3 3.2Z"/>
                    </svg>
                </button>
            </div>
            <small id="assistant-privacy">{{ __('Keep passport and payment details out of your message.') }}</small>
        </fieldset>
    </form>
    </section>
</div>
@endsection
