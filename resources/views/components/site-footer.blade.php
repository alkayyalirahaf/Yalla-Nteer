<footer class="site-footer">
    <div class="wrap site-footer__inner">
        <div class="site-footer__main">
            <a class="brand" href="{{ route('home') }}"><x-site-wordmark /></a>
            <nav aria-labelledby="footer-travel">
                <h2 id="footer-travel">{{ __('Plan your trip') }}</h2>
                <ul class="site-footer__links">
                    <li><a href="{{ request()->routeIs('home') ? '#flight-search' : route('flights.search') }}">{{ __('Flights') }}</a></li>
                    <li><a href="{{ route('destinations') }}">{{ __('Destinations') }}</a></li>
                    <li><a href="{{ route('booking.lookup') }}">{{ __('Booking lookup') }}</a></li>
                </ul>
            </nav>
            <nav aria-labelledby="footer-help">
                <h2 id="footer-help">{{ __('Help') }}</h2>
                <ul class="site-footer__links">
                    <li><a class="site-footer__contact" href="{{ route('contact') }}">{{ __('Contact') }}</a></li>
                    <li><a href="{{ route('faq') }}">{{ __('FAQ') }}</a></li>
                </ul>
            </nav>
        </div>
        <div class="site-footer__bottom">
            <small>© {{ now()->year }} {{ __('Wijha') }}</small>
            <nav aria-label="{{ __('Footer') }}">
                <ul class="site-footer__inline-links">
                    <li><a href="{{ route('about') }}">{{ __('About') }}</a></li>
                    <li><a href="{{ route('terms') }}">{{ __('Terms') }}</a></li>
                    <li><a href="{{ route('privacy') }}">{{ __('Privacy') }}</a></li>
                </ul>
            </nav>
        </div>
    </div>
</footer>
