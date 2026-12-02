@extends('layouts.app')

@section('title', __('Find your next flight'))
@section('body-class', 'landing landing-home')
@section('display-font')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@0,500..700;1,500..700&amp;display=swap">
@endsection

@section('navigation')
    <div class="landing-nav-links">
        <a href="#flight-search">{{ __('Flights') }}</a>
        <a href="#destinations">{{ __('Destinations') }}</a>
        <a href="{{ route('my.bookings') }}">{{ __('My bookings') }}</a>
    </div>
    <div class="landing-nav-actions">
        <x-nav-account />
        <a class="button landing-nav-book" href="#flight-search">{{ __('Find a Flight') }}</a>
    </div>
@endsection

@section('content')
<section class="landing-hero" aria-labelledby="landing-title">
    <div class="landing-hero-image" aria-hidden="true">
        <img src="{{ asset('assets/landing/amman.webp') }}" width="610" height="430" alt="" fetchpriority="high">
        <video id="wijha-hero-video" data-hero-video="{{ asset('assets/landing/wijha-hero.mp4') }}"
            muted loop playsinline preload="none" tabindex="-1" hidden></video>
    </div>
    <div class="landing-wrap hero-copy">
        <h1 id="landing-title">{{ __('Your next flight') }} <span>{{ __('starts here.') }}</span></h1>
        <p>{{ __('Search flights and compare fares, or plan your trip with our AI assistant.') }}</p>
        <div class="actions">
            <a class="button" href="#flight-search">{{ __('Explore Flights') }} <span aria-hidden="true">↗</span></a>
            <button class="hero-video-toggle" type="button" data-hero-video-toggle hidden
                aria-controls="wijha-hero-video" data-play-label="{{ __('Play background video') }}"
                data-pause-label="{{ __('Pause background video') }}">{{ __('Pause background video') }}</button>
        </div>
    </div>
    <div class="landing-wrap reservation-tools"><x-landing-travel-tools /></div>
</section>
<div class="landing-wrap assistant-entry">
    <a href="{{ route('my.assistant') }}">
        <x-landing-icon name="AI Conversations" />
        {{ __('Plan your trip with Wijha Assistant') }}
    </a>
</div>

<div class="landing-journey">

    <section id="destinations" class="destination-showcase" aria-labelledby="destination-showcase-title" data-destination-carousel>
        <div class="landing-wrap showcase-heading">
            <h2 id="destination-showcase-title">{{ __('See the world') }}</h2>
            <a class="destination-directory-link" href="{{ route('destinations') }}">
                {{ __('Browse all destinations') }} <span aria-hidden="true">&#8599;</span>
            </a>
        </div>
        <div id="featured-destinations" class="landing-wrap featured-destinations">
            @foreach([
                ['Istanbul', 'TR', 'istanbul.webp', 129],
                ['Dubai', 'AE', 'dubai.webp', 159],
                ['Paris', 'FR', 'paris.webp', 249],
                ['Cairo', 'EG', 'catalog/eg.webp', 95],
                ['Rome', 'IT', 'catalog/it.webp', 219],
                ['Doha', 'QA', 'catalog/qa.webp', 149],
            ] as [$city, $country, $photo, $fare])
                <a class="destination-slide" href="{{ route('destinations') }}#destination-{{ strtolower($country) }}">
                    <img src="{{ asset('assets/landing/' . $photo) }}" alt="" width="640" height="425" loading="lazy" decoding="async">
                    <span class="destination-slide-copy">
                        <strong>{{ __($city) }}</strong>
                        <span class="destination-slide-fare">{{ __('Sample fare from :fare JOD', ['fare' => $fare]) }}</span>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="landing-wrap destination-carousel-controls" data-destination-controls hidden>
            <button type="button" data-destination-previous aria-controls="featured-destinations" aria-label="{{ __('Previous destination') }}"><span aria-hidden="true">&larr;</span></button>
            <button type="button" data-destination-next aria-controls="featured-destinations" aria-label="{{ __('Next destination') }}"><span aria-hidden="true">&rarr;</span></button>
            <button type="button" data-destination-autoplay aria-controls="featured-destinations"
                data-resume-label="{{ __('Resume slideshow') }}" data-pause-label="{{ __('Pause slideshow') }}">{{ __('Pause slideshow') }}</button>
        </div>
    </section>

    <section class="landing-wrap landing-section landing-split" id="ai-copilot" data-reveal>
        <div>
            <h2>{{ __('A world of possibilities.') }} <em>{{ __('One smart conversation.') }}</em></h2>
            <p>{{ __("Tell your AI copilot where you'd like to go. It can help you find flights, compare cabin options, and explore destination tips before you book.") }}</p>
            <a class="button" href="{{ route('assistant') }}">{{ __('Start Planning with AI') }} ↗</a>
        </div>
        <div class="copilot-preview">
            <div class="preview-header"><strong>{{ __('Wijha Copilot') }}</strong><span>{{ __('Conversation preview') }}</span></div>
            <p class="chat-question" data-preview-question>{{ __('Help me find a flight to Istanbul.') }}</p>
            <p class="chat-answer" data-preview-answer aria-live="polite">{{ __('Where are you flying from? Share your dates and I can help you compare routes.') }}</p>
            <div class="prompt-list" aria-label="{{ __('Try an example prompt') }}">
                @foreach([
                    'Help me find a flight to Istanbul.' => 'Where are you flying from? Share your dates and I can help you compare routes.',
                    'Compare economy and business class.' => 'Compare the fare, baggage rules, and seat options for the same flight. What route are you considering?',
                    'When is the best season to visit Paris?' => 'Spring and autumn are good starting points for milder weather. What would you like to do in Paris?',
                ] as $prompt => $answer)
                    <button type="button" data-prompt="{{ __($answer) }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ __($prompt) }}</button>
                @endforeach
            </div>
        </div>
    </section>
</div>

<section class="landing-wrap landing-section" id="how-it-works" data-reveal>
    <h2>{{ __('From takeoff plans') }} <em>{{ __('to boarding pass.') }}</em></h2>
    <ol class="booking-steps">
        @foreach([
            ['search', 'Find your flight', 'Compare routes, schedules, and fares.'],
            ['seat', 'Choose your cabin and seat', 'Review fare options and available seats.'],
            ['card', 'Add passenger details and pay', 'Review your itinerary and passenger details before paying.'],
            ['ticket', 'Access your ticket', 'Find it in your bookings when you’re ready to travel.'],
        ] as [$icon, $heading, $description])
            <li>
                <span class="step-number">0{{ $loop->iteration }}</span>
                <x-landing-icon :name="$icon" />
                <h3>{{ __($heading) }}</h3>
                <p>{{ __($description) }}</p>
            </li>
        @endforeach
    </ol>
</section>

<section class="landing-wrap landing-section landing-split" id="cabins" data-reveal>
    <div>
        <h2>{{ __('Choose how') }} <em>{{ __('you fly.') }}</em></h2>
        <p>{{ __('Choose a cabin and try selecting a seat. Your actual seat is selected during booking.') }}</p>
        <fieldset class="cabin-options">
            <legend class="sr-only">{{ __('Preview a cabin class') }}</legend>
            @foreach(['Economy' => 6, 'Business' => 4, 'First' => 2] as $cabin => $columns)
                <label><input type="radio" name="cabin-preview" value="{{ strtolower($cabin) }}" class="sr-only" @checked($loop->first)><span>{{ __($cabin) }}</span></label>
            @endforeach
        </fieldset>
    </div>
    <div class="cabin-preview">
        @foreach(['Economy' => 6, 'Business' => 4, 'First' => 2] as $cabin => $columns)
            <figure data-cabin="{{ strtolower($cabin) }}" @if(!$loop->first) hidden @endif>
                <figcaption><strong>{{ __($cabin) }}</strong><span>{{ __('Illustrative seat map') }}</span></figcaption>
                <fieldset class="seat-grid" style="--seat-columns: {{ $columns }}" dir="ltr">
                    <legend class="sr-only">{{ __('Choose a seat') }}</legend>
                    @foreach(range(1, 4) as $row)
                        @foreach(range(1, $columns) as $seat)
                            @php($seatNumber = $row.chr(64 + $seat))
                            <label>
                                <input class="sr-only" type="radio" name="preview-seat-{{ strtolower($cabin) }}" value="{{ $seatNumber }}" @disabled($row === 2 && $seat === 1)>
                                <span class="seat">{{ $seatNumber }}</span>
                            </label>
                            @if($seat === $columns / 2)<span class="seat-aisle">{{ $row }}</span>@endif
                        @endforeach
                    @endforeach
                </fieldset>
                <ul class="preview-seat-legend">
                    <li>{{ __('Available') }}</li>
                    <li>{{ __('Selected') }}</li>
                    <li>{{ __('Unavailable') }}</li>
                </ul>
                <a class="landing-text-link" href="{{ route('flights.search', ['cabin' => strtolower($cabin)]) }}">{{ __('Compare :cabin flights', ['cabin' => app()->isLocale('ar') ? __($cabin) : strtolower($cabin)]) }} ↗</a>
            </figure>
        @endforeach
    </div>
</section>

@endsection
