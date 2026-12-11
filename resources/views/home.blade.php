@extends('layouts.app')
@section('title', 'Costa Living — Stay Beyond Ordinary in Bangalore')
@section('content')
<main class="home">
    <x-hero>
        <div class="container hero-search">
            <x-search-bar />
        </div>
    </x-hero>

    <section class="container section">
        <div class="section-head">
            <h2 class="section-title">Our Properties</h2>
            <a class="view-all" href="{{ route('stays') }}"><span class="view-all-long">View All Properties</span><span class="view-all-short">View All</span> <x-ui-icon name="arrow" :size="18" /></a>
        </div>
        <div class="property-row">
            @foreach($homes as $home)
                <x-property-card :home="$home" />
            @endforeach
        </div>
    </section>

    <section class="container section section-ruled">
        <div class="section-head">
            <h2 class="section-title">Choose Your Stay</h2>
        </div>
        <div class="stay-grid">
            @foreach(config('costa.stay_types') as $stay)
                <x-stay-card :stay="$stay" />
            @endforeach
        </div>
    </section>

    <section class="container section-amenities">
        <x-amenities-strip />
    </section>
</main>
@endsection
