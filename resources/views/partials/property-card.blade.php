<article class="property-card">
    <a class="property-image" href="/properties/{{ $property->id ?? 1 }}">
        <img src="{{ $property->image_url ?? 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900' }}" alt="{{ $property->title ?? 'Property' }}">
        <span class="image-tag">{{ $property->badge ?? 'Featured' }}</span>
    </a>
    <button class="favorite-btn" type="button" data-favorite aria-label="Save property">♡</button>
    <div class="property-info">
        <div class="property-title-row"><h3>{{ $property->title ?? 'Modern family apartment' }}</h3><strong>{{ $property->price_label ?? '$650' }}<small>/ month</small></strong></div>
        <p class="muted">⌖ {{ $property->location ?? 'Gaza, Palestine' }}</p>
        <div class="property-meta"><span>▤ {{ $property->beds ?? 2 }} beds</span><span>♧ {{ $property->baths ?? 1 }} baths</span><span>▱ {{ $property->area ?? 110 }} m²</span></div>
        <div class="property-rating"><span>★</span> {{ $property->rating ?? '4.8' }} <small>({{ $property->reviews ?? 24 }} reviews)</small></div>
    </div>
</article>
