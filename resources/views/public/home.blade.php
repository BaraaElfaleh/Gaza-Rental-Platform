@extends('layouts.public')
@section('title', 'Find your next place | Aqar')
@section('page')
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="eyebrow"><i></i> {{ __('A BETTER WAY TO FIND A HOME') }}</span>
        <h1><em>{{ __('Find a place to call yours.') }}</em></h1>
        <p>{{ __('Explore trusted rentals, compare your options and book your next stay with confidence.') }}</p>
        <form class="search-panel" action="/properties" method="GET">
            <label><small>{{ __('LOCATION') }}</small><select name="city"><option value="">{{ __('Any city') }}</option><option value="Gaza">{{ __('Gaza') }}</option><option value="Deir al-Balah">{{ __('Deir al-Balah') }}</option><option value="Khan Younis">{{ __('Khan Younis') }}</option></select></label>
            <label><small>{{ __('PROPERTY TYPE') }}</small><select name="type"><option value="">{{ __('All types') }}</option><option value="Apartment">{{ __('Apartment') }}</option><option value="Villa">{{ __('Villa') }}</option><option value="Office">{{ __('Office') }}</option><option value="Land">{{ __('Land') }}</option></select></label>
            <label><small>{{ __('RENTAL PERIOD') }}</small><select name="period"><option value="">{{ __('Any period') }}</option><option value="Daily">{{ __('Daily') }}</option><option value="Monthly">{{ __('Monthly') }}</option><option value="Yearly">{{ __('Yearly') }}</option></select></label>
            <button class="btn btn-primary" type="submit">{{ __('⌕ Search properties') }}</button>
        </form>
        <div class="hero-trust"><span>{{ __('✓ Verified listings') }}</span><span>{{ __('✓ Clear pricing') }}</span><span>{{ __('✓ Secure booking') }}</span></div>
    </div>
</section>
@if($sliders->isNotEmpty())
<div style="display:flex;gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;padding:24px;max-width:1200px;margin:0 auto">
    @foreach($sliders as $slider)
    <article style="flex:0 0 min(100%, 560px);scroll-snap-align:start">
        @if($slider->image)<img src="{{ $slider->imageUrl() }}" alt="{{ $slider->title }}" style="width:100%;height:260px;object-fit:cover;border-radius:16px">@endif
        <h3>{{ $slider->title }}</h3>
        <p>{{ $slider->description }}</p>
    </article>
    @endforeach
</div>
@endif

<section class="section container">
    <div class="section-heading"><div><span class="eyebrow">{{ __('CURATED FOR YOU') }}</span><h2>{{ __('Explore popular stays') }}</h2><p class="muted">{{ __('Spaces worth discovering, selected for your next move.') }}</p></div><a class="text-link" href="/properties">{{ __('View all properties →') }}</a></div>
    <div class="property-grid">@for($i=0;$i<3;$i++) @include('partials.property-card', ['property' => (object)['id'=>$i+1,'title'=>['Sunlit city apartment','Contemporary family villa','Quiet furnished studio'][$i],'image_url'=>['https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900','https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=900','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900'][$i],'price_label'=>['$420','$1,200','$280'][$i],'beds'=>[2,4,1][$i],'baths'=>[1,3,1][$i],'area'=>[95,240,48][$i]]]) @endfor</div>
</section>
<section class="section soft-section"><div class="container split-section"><div><span class="eyebrow">{{ __('SEARCH, YOUR WAY') }}</span><h2>Tell us what you need.<br><em>We’ll help you find it.</em></h2><p class="muted">Describe your ideal property naturally and let the Aqar assistant help narrow down the options.</p><a class="btn btn-primary" href="/assistant">{{ __('Try the AI assistant ✦') }}</a></div><div class="assistant-preview"><div class="chat-top"><span class="bot-avatar">✦</span><div><b>Aqar Assistant</b><small><i class="online-dot"></i> Online</small></div></div><div class="chat-bubble">I’m looking for a furnished apartment in Gaza, two bedrooms, with parking.</div><div class="chat-reply">Of course! I can help with that. What is your preferred monthly budget?</div><div class="chat-input-preview">Describe your ideal home… <span>➤</span></div></div></div></section>
<section class="section container"><div class="section-heading"><div><span class="eyebrow">{{ __('SIMPLE & CLEAR') }}</span><h2>{{ __('Your next home in 3 steps') }}</h2></div></div><div class="steps-grid"><div class="step-card"><span>01</span><h3>{{ __('Discover') }}</h3><p>{{ __('Search verified listings with filters that make sense.') }}</p></div><div class="step-card"><span>02</span><h3>{{ __('Choose') }}</h3><p>{{ __('Compare details, prices, amenities and reviews.') }}</p></div><div class="step-card"><span>03</span><h3>{{ __('Book') }}</h3><p>{{ __('Send your request and follow every step in one place.') }}</p></div></div></section>
@endsection
