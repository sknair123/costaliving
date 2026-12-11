@props(['stay'])
<a href="{{ $stay['href'] ?? route('stays') }}" class="stay-card">
    <img src="{{ $stay['image'] }}" alt="{{ $stay['title'] }}" loading="lazy">
    <span class="card-shade"></span>
    <span class="stay-card-body">
        <x-ui-icon :name="$stay['icon']" :size="30" />
        <span class="card-title">{{ $stay['title'] }}</span>
        <span class="card-subtitle">{{ $stay['subtitle'] }}</span>
    </span>
</a>
