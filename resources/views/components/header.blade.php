@php
    $nav = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Properties', 'href' => route('stays'), 'active' => request()->routeIs('stay.show'),
            'children' => collect(config('costa.nav_properties'))->map(fn ($p) => ['label' => $p['label'], 'href' => route('stay.show', $p['slug'])])
                ->push(['label' => 'View all properties', 'href' => route('stays')])->all()],
        ['label' => 'Stays', 'href' => route('stays'), 'active' => request()->routeIs('stays'),
            'children' => collect(config('costa.stay_types'))->map(fn ($t) => ['label' => $t['title'], 'href' => route('stays')])->all()],
        ['label' => 'Offers', 'href' => config('costa.offers_url') ?: route('contact'), 'active' => false],
        ['label' => 'About', 'href' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Contact', 'href' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp
<header class="site-header" x-data="{ menu: false }" @keydown.escape.window="menu = false">
    <div class="header-inner">
        <button type="button" class="header-icon menu-button" @click="menu = true" aria-label="Open menu" :aria-expanded="menu">
            <x-ui-icon name="menu" :size="28" />
        </button>

        <x-logo class="header-logo" />

        <nav class="main-nav" aria-label="Main">
            @foreach($nav as $item)
                @if(!empty($item['children']))
                    <div class="nav-dropdown">
                        <a href="{{ $item['href'] }}" @class(['nav-link', 'is-active' => $item['active']]) aria-haspopup="true">{{ $item['label'] }} <x-ui-icon name="chevron" :size="14" /></a>
                        <div class="dropdown-panel">
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['href'] }}">{{ $child['label'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item['href'] }}" @class(['nav-link', 'is-active' => $item['active']])>{{ $item['label'] }}</a>
                @endif
            @endforeach
        </nav>

        <div class="header-actions">
            <x-whatsapp-link class="header-icon whatsapp-icon" aria-label="Chat on WhatsApp"><x-ui-icon name="whatsapp" :size="28" /></x-whatsapp-link>
            <x-whatsapp-link class="btn-gold header-cta">Book on WhatsApp</x-whatsapp-link>
        </div>
    </div>

    <x-mobile-menu :nav="$nav" />
</header>
