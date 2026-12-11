{{-- Submits to the stays page. `area` is filtered by SiteController::stays; dates and guests are sent along but not used by the backend yet. --}}
<form action="{{ route('stays') }}" method="get" {{ $attributes->merge(['class' => 'search-bar']) }} role="search">
    <label class="search-field search-location">
        <x-ui-icon name="pin" :size="22" />
        <span class="sr-only">Location</span>
        <select name="area">
            <option value="">Bangalore</option>
            @foreach(config('costa.search_areas') as $area)
                <option value="{{ $area }}" @selected(request('area') === $area)>{{ $area }}</option>
            @endforeach
        </select>
        <x-ui-icon name="chevron" :size="16" class="search-chevron" />
    </label>
    <div class="search-field search-dates">
        <x-ui-icon name="calendar" :size="22" />
        <label><span class="sr-only">Check-in</span><input type="text" name="checkin" value="{{ request('checkin') }}" placeholder="Check-in" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'"></label>
        <span class="dash" aria-hidden="true">–</span>
        <label><span class="sr-only">Check-out</span><input type="text" name="checkout" value="{{ request('checkout') }}" placeholder="Check-out" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'"></label>
    </div>
    <label class="search-field search-guests">
        <x-ui-icon name="user" :size="22" />
        <span class="sr-only">Guests</span>
        <select name="guests">
            <option value="">Guests</option>
            @foreach([1, 2, 3, 4, 6] as $n)
                <option value="{{ $n }}" @selected((string) request('guests') === (string) $n)>{{ $n }} {{ Str::plural('guest', $n) }}</option>
            @endforeach
        </select>
        <x-ui-icon name="chevron" :size="16" class="search-chevron" />
    </label>
    <button type="submit" class="btn-gold search-submit"><x-ui-icon name="search" :size="20" /> Search Stays</button>
</form>
