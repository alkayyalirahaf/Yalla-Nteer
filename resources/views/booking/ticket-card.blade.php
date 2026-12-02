@php($flight = $leg->flight)
<article class="flight-ticket" @if($standalone ?? false) id="ticket" @endif data-number="{{ $ticket->ticket_number }}">
    <div>
    <header>
        <div><p class="cabin">{{ __('Wijha') }}</p><h1>{{ __('Electronic ticket') }}</h1></div>
        <strong class="cabin">{{ $leg->flightClass->class }}</strong>
    </header>
    <section>
        <p class="label">{{ __('Passenger') }}</p>
        <h2>{{ $ticket->passenger->first_name }} {{ $ticket->passenger->last_name }}</h2>
        <p class="route" dir="ltr">{{ $flight->originAirport->code }} &rarr; {{ $flight->destinationAirport->code }}</p>
        <dl>
            <div><dt>{{ __('Booking reference') }}</dt><dd>{{ $bookingCode }}</dd></div>
            <div><dt>{{ __('Flight') }}</dt><dd>{{ $flight->flight_number }} &middot; {{ $flight->airline->name }}</dd></div>
            <div><dt>{{ __('Departure') }}</dt><dd>{{ $flight->departure_at->format('d M Y, H:i T') }}</dd></div>
            <div><dt>{{ __('Cabin') }}</dt><dd>{{ __(ucfirst($leg->flightClass->class)) }}</dd></div>
            <div><dt>{{ __('Seat') }}</dt><dd>{{ $ticket->seat?->seat_number ?? __('Unassigned') }}</dd></div>
        </dl>
        <p class="ticket-id">{{ __('Ticket number') }} <strong>{{ $ticket->ticket_number }}</strong></p>
    </section>
    </div>
    <aside class="stub" aria-label="{{ __('Ticket stub') }}">
        <header>{{ __('Wijha') }}</header>
        <section>
            <p class="label">{{ __('Passenger') }}</p>
            <h2>{{ $ticket->passenger->first_name }} {{ $ticket->passenger->last_name }}</h2>
            <p dir="ltr">{{ $flight->originAirport->code }} &rarr; {{ $flight->destinationAirport->code }}</p>
            <dl>
                <div><dt>{{ __('Flight') }}</dt><dd>{{ $flight->flight_number }}</dd></div>
                <div><dt>{{ __('Seat') }}</dt><dd>{{ $ticket->seat?->seat_number ?? __('Unassigned') }}</dd></div>
                <div><dt>{{ __('Date') }}</dt><dd>{{ $flight->departure_at->format('d M') }}</dd></div>
                <div><dt>{{ __('Time') }}</dt><dd>{{ $flight->departure_at->format('H:i') }}</dd></div>
            </dl>
            <p class="ticket-id">{{ $ticket->ticket_number }}</p>
        </section>
    </aside>
</article>
