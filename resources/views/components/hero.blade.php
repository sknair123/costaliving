@php $hero = config('costa.hero'); @endphp
<section class="hero">
    <img class="hero-image" src="{{ $hero['image'] }}" alt="A warmly lit Costa Living bedroom" fetchpriority="high">
    <div class="hero-shade"></div>
    <div class="hero-content">
        <p class="eyebrow">{{ $hero['eyebrow'] }}</p>
        <h1 class="hero-title">{{ $hero['title'] }}</h1>
        <ul class="hero-highlights">
            @foreach($hero['highlights'] as $highlight)
                <li><a href="{{ route('stays') }}">{{ $highlight }}</a></li>
            @endforeach
        </ul>
    </div>
    {{ $slot }}
</section>
