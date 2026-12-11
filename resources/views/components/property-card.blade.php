@props(['home', 'showPrice' => false])
<a href="{{ route('stay.show', $home['slug']) }}" {{ $attributes->merge(['class' => 'property-card']) }}>
    <img src="https://images.unsplash.com/{{ $home['image'] }}?auto=format&fit=crop&w=900&q=85" alt="Inside {{ $home['name'] }}" loading="lazy">
    <span class="card-shade"></span>
    <span class="property-card-body">
        <span class="card-title">{{ $home['name'] }}</span>
        <span class="card-subtitle">{{ $home['type'] }}</span>
        <span class="property-card-foot">
            <span class="card-location"><x-ui-icon name="pin" :size="15" /> {{ $home['area'] }}, Bengaluru</span>
            <x-ui-icon name="arrow-circle" :size="30" class="card-arrow" />
        </span>
        @if($showPrice)
            <span class="card-price">From ₹{{ number_format($home['price']) }} / night · {{ $home['beds'] }} {{ Str::plural('bedroom', $home['beds']) }}</span>
        @endif
    </span>
</a>
