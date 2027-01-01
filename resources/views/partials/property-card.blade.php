@php($price = $property->prices->first())
<article class="property-card">
    <a class="property-image" href="/properties/{{ $property->id }}"><span aria-hidden="true">⌂</span><span class="image-tag">{{ __(ucfirst($property->property_type)) }}</span></a>
    <button class="favorite-btn" type="button" data-favorite aria-label="{{ __('Save property') }}">♡</button>
    <div class="property-info">
        <h3><a href="/properties/{{ $property->id }}">{{ $property->title }}</a></h3>
        <p class="muted">{{ $property->address?->city?->city_name }}</p>
        <div class="property-meta"><span>{{ __('Rooms') }}: {{ $property->rooms_count }}</span><span>{{ $property->area_sqm }} m²</span></div>
        @if($price)<strong class="price">${{ number_format($price->price) }} <small>/ {{ __(ucfirst($price->rental_period)) }}</small></strong>@endif
    </div>
</article>
