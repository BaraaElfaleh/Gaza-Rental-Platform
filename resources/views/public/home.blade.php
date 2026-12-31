@extends('layouts.public')
@section('title', 'Aqar | عقار')
@section('page')
<section class="hero-wrap"><div class="hero"><div class="hero-content">
    <h1>{{ __('Find a place to call yours.') }}</h1>
    <p>{{ __('Explore trusted rentals, compare your options and book your next stay with confidence.') }}</p>
    <a class="btn btn-primary" href="/properties">{{ __('Browse properties') }}</a>
</div></div></section>
<section class="block"><div class="block-head"><h2>{{ __('Browse by type') }}</h2></div>
    <div class="tiles">@foreach(['apartment'=>'1600607687939-ce8a6c25118c','villa'=>'1613490493576-7fde63acd811','studio'=>'1616486338812-3dadae4b4ace','office'=>'1497366216548-37526070297c'] as $type=>$img)
        <a class="tile" href="/properties?type={{ $type }}"><img src="https://images.unsplash.com/photo-{{ $img }}?w=900" alt="" loading="lazy"><span>{{ __(ucfirst($type)) }}</span></a>
    @endforeach</div>
</section>
@if($properties->isNotEmpty())
<section class="block band"><div class="block-head"><h2>{{ __('Newest properties') }}</h2><a class="nav-line" href="/properties">{{ __('View all') }}</a></div>
    <div class="property-grid">@foreach($properties as $property) @include('partials.property-card') @endforeach</div>
</section>
@endif
@foreach($sliders as $slider)
<section class="block feature">@if($slider->image)<img src="{{ $slider->imageUrl() }}" alt="{{ $slider->title }}">@endif<div><h2>{{ $slider->title }}</h2><p class="muted">{{ $slider->description }}</p></div></section>
@endforeach
<section class="block feature"><div><h2>{{ __('Tell us what you need.') }}</h2><p class="muted">{{ __('Describe your ideal property and the assistant will help narrow down the options.') }}</p><a class="btn btn-primary" href="/assistant">{{ __('AI assistant') }}</a></div></section>
@endsection
