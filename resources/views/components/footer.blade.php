<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <x-logo class="footer-logo" />
            <p>Serviced apartments, hotel rooms and colive spaces across Bangalore.</p>
        </div>
        <div class="footer-col">
            <h2>Explore</h2>
            <a href="{{ route('stays') }}">All stays</a>
            <a href="{{ route('about') }}">About us</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>
        <div class="footer-col">
            <h2>Get in touch</h2>
            <a href="mailto:{{ config('costa.email') }}"><x-ui-icon name="mail" :size="16" /> {{ config('costa.email') }}</a>
            <a href="{{ config('costa.instagram') }}" target="_blank" rel="noopener"><x-ui-icon name="instagram" :size="16" /> Instagram</a>
            <span><x-ui-icon name="pin" :size="16" /> Bangalore, India</span>
        </div>
        <div class="footer-col footer-cta">
            <h2>Book your stay</h2>
            <p>Message us and we’ll find the right room for you.</p>
            <x-whatsapp-link class="btn-gold"><x-ui-icon name="whatsapp" :size="18" /> Book on WhatsApp</x-whatsapp-link>
        </div>
    </div>
    <div class="footer-bottom">© {{ date('Y') }} Costa Living · {{ config('costa.tagline') }}</div>
</footer>
