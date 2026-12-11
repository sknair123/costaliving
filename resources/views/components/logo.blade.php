{{-- Text wordmark matching the design. Colour follows `color` (currentColor). Swap for an SVG logo when the final artwork is available. --}}
<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'logo']) }} aria-label="Costa Living — home">
    <span class="logo-costa">COSTA</span>
    <span class="logo-living">LIVING</span>
    <span class="logo-tagline">{{ config('costa.tagline') }}</span>
</a>
