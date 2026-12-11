@props(['nav'])
<div class="mobile-menu" x-cloak x-show="menu" x-transition.opacity @click.self="menu = false">
    <div class="mobile-menu-panel" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="mobile-menu-top">
            <x-logo class="mobile-menu-logo" />
            <button type="button" class="header-icon" @click="menu = false" aria-label="Close menu"><x-ui-icon name="close" :size="26" /></button>
        </div>
        <nav class="mobile-nav" aria-label="Mobile">
            @foreach($nav as $item)
                @if(!empty($item['children']))
                    <div x-data="{ open: false }" class="mobile-group">
                        <button type="button" @class(['mobile-link', 'is-active' => $item['active']]) @click="open = !open" :aria-expanded="open">
                            {{ $item['label'] }} <x-ui-icon name="chevron" :size="18" ::class="open && 'is-flipped'" />
                        </button>
                        <div x-show="open" x-transition class="mobile-sub">
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['href'] }}">{{ $child['label'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item['href'] }}" @class(['mobile-link', 'is-active' => $item['active']])>{{ $item['label'] }}</a>
                @endif
            @endforeach
        </nav>
        <x-whatsapp-link class="btn-gold mobile-menu-cta"><x-ui-icon name="whatsapp" :size="20" /> Book on WhatsApp</x-whatsapp-link>
    </div>
</div>
