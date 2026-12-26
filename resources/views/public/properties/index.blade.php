@extends('layouts.public')
@section('title', 'Browse properties | Aqar')
@section('page')
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow">FIND YOUR SPACE</span><h1>Explore properties</h1><p>Thoughtful spaces for every plan and every budget.</p></div></section>
<section class="section container">
<form class="filter-bar" method="GET"><input name="q" value="{{ request('q') }}" placeholder="Search by title or area…"><select name="city"><option value="">All cities</option><option>Gaza</option><option>Deir al-Balah</option></select><select name="type"><option value="">Property type</option><option>Apartment</option><option>Villa</option></select><select name="period"><option value="">Rental period</option><option>Daily</option><option>Monthly</option><option>Yearly</option></select><button class="btn btn-primary">Apply filters</button></form>
<div class="results-heading"><div><h2>Available properties</h2><p class="muted">Showing curated places to get you started.</p></div><select><option>Recommended</option><option>Price: low to high</option><option>Newest first</option><option>Top rated</option></select></div>
<div class="property-grid">@for($i=0;$i<6;$i++) @include('partials.property-card', ['property'=>(object)['id'=>$i+1,'title'=>['Sunlit city apartment','Contemporary family villa','Quiet furnished studio','Modern central flat','Garden view residence','Bright family home'][$i],'image_url'=>['https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900','https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=900','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=900','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=900','https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=900','https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=900'][$i],'price_label'=>['$420','$1,200','$280','$560','$780','$690'][$i],'beds'=>[2,4,1,3,3,3][$i],'baths'=>[1,3,1,2,2,2][$i],'area'=>[95,240,48,130,160,145][$i]]]) @endfor</div>
@include('partials.pagination', ['items' => $properties ?? null])
</section>
@endsection
