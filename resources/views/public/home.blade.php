@extends('layouts.public')
@section('title', 'Find your next place | Aqar')
@section('page')
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="eyebrow"><i></i> A BETTER WAY TO FIND A HOME</span>
        <h1>Find a place<br>to <em>call yours.</em></h1>
        <p>Explore trusted rentals, compare your options and book your next stay with confidence.</p>
        <form class="search-panel" action="/properties" method="GET">
            <label><small>LOCATION</small><select name="city"><option value="">Any city</option><option>Gaza</option><option>Deir al-Balah</option><option>Khan Younis</option></select></label>
            <label><small>PROPERTY TYPE</small><select name="type"><option value="">All types</option><option>Apartment</option><option>Villa</option><option>Office</option><option>Land</option></select></label>
            <label><small>RENTAL PERIOD</small><select name="period"><option value="">Any period</option><option>Daily</option><option>Monthly</option><option>Yearly</option></select></label>
            <button class="btn btn-primary" type="submit">⌕ Search properties</button>
        </form>
        <div class="hero-trust"><span>✓ Verified listings</span><span>✓ Clear pricing</span><span>✓ Secure booking</span></div>
    </div>
</section>
<section class="section container">
    <div class="section-heading"><div><span class="eyebrow">CURATED FOR YOU</span><h2>Explore popular stays</h2><p class="muted">Spaces worth discovering, selected for your next move.</p></div><a class="text-link" href="/properties">View all properties →</a></div>
    <div class="property-grid">@for($i=0;$i<3;$i++) @include('partials.property-card', ['property' => (object)['id'=>$i+1,'title'=>['Sunlit city apartment','Contemporary family villa','Quiet furnished studio'][$i],'image_url'=>['https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900','https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=900','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900'][$i],'price_label'=>['$420','$1,200','$280'][$i],'beds'=>[2,4,1][$i],'baths'=>[1,3,1][$i],'area'=>[95,240,48][$i]]]) @endfor</div>
</section>
<section class="section soft-section"><div class="container split-section"><div><span class="eyebrow">SEARCH, YOUR WAY</span><h2>Tell us what you need.<br><em>We’ll help you find it.</em></h2><p class="muted">Describe your ideal property naturally and let the Aqar assistant help narrow down the options.</p><a class="btn btn-primary" href="/assistant">Try the AI assistant ✦</a></div><div class="assistant-preview"><div class="chat-top"><span class="bot-avatar">✦</span><div><b>Aqar Assistant</b><small><i class="online-dot"></i> Online</small></div></div><div class="chat-bubble">I’m looking for a furnished apartment in Gaza, two bedrooms, with parking.</div><div class="chat-reply">Of course! I can help with that. What is your preferred monthly budget?</div><div class="chat-input-preview">Describe your ideal home… <span>➤</span></div></div></div></section>
<section class="section container"><div class="section-heading"><div><span class="eyebrow">SIMPLE & CLEAR</span><h2>Your next home in 3 steps</h2></div></div><div class="steps-grid"><div class="step-card"><span>01</span><h3>Discover</h3><p>Search verified listings with filters that make sense.</p></div><div class="step-card"><span>02</span><h3>Choose</h3><p>Compare details, prices, amenities and reviews.</p></div><div class="step-card"><span>03</span><h3>Book</h3><p>Send your request and follow every step in one place.</p></div></div></section>
@endsection
