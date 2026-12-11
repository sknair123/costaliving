<ul {{ $attributes->merge(['class' => 'amenities-strip']) }}>
    @foreach(config('costa.amenities') as $amenity)
        <li><x-ui-icon :name="$amenity['icon']" :size="34" /><span>{{ $amenity['label'] }}</span></li>
    @endforeach
</ul>
