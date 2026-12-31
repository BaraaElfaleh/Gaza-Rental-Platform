@extends('layouts.dashboard')
@section('title', 'Edit property | Aqar')
@section('page_name', 'Edit property')
@section('page')
@php
$workspace = 'Landlord';
$roleLabel = 'Landlord';
$navigation = [['label'=>'Overview','url'=>'/landlord','icon'=>'▦'], ['label'=>'My properties','url'=>'/landlord/properties','icon'=>'⌂'], ['label'=>'Bookings','url'=>'/landlord/bookings','icon'=>'▣'], ['label'=>'Prices & services','url'=>'/landlord/pricing','icon'=>'＄'], ['label'=>'Promotions','url'=>'/landlord/promotions','icon'=>'✧'], ['label'=>'Ads','url'=>'/landlord/ads','icon'=>'▣'], ['label'=>'Reviews','url'=>'/landlord/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/landlord/profile','icon'=>'♙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">LANDLORD WORKSPACE</span><h1>Edit property</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="panel form-panel"><div class="panel-heading"><div><h2>Property information</h2><p class="muted">Add clear, accurate details to help tenants make a decision.</p></div></div>
<form class="form-grid" method="POST" action="" onsubmit="return false">@csrf
<label class="span-2">Property title<input name="title" placeholder="e.g. Bright apartment near the city center" required></label>
<label>Property type<select name="property_type"><option>Apartment</option><option>Villa</option><option>Office</option><option>Shop</option><option>Land</option></select></label>
<label>City<select name="city_id"><option>Select a city</option><option>Gaza</option><option>Deir al-Balah</option></select></label>
<label>District / area<input name="district"></label><label>Street address<input name="street"></label>
<label>Bedrooms<input type="number" name="rooms_count" min="0"></label><label>Area (m²)<input type="number" name="area_sqm" min="1"></label>
<label class="span-2">Description<textarea name="description" rows="5" placeholder="Describe the property, its layout and nearby services…"></textarea></label>
<label>Rental period<select><option>Monthly</option><option>Daily</option><option>Yearly</option></select></label><label>Base price<input type="number" step="0.01" placeholder="0.00"></label>
<label class="span-2">Property photos<input type="file" multiple accept="image/*"><small class="muted">Upload clear images. Choose one primary image after upload.</small></label>
<div class="span-2 form-actions"><a class="btn btn-outline" href="/landlord/properties">Cancel</a><button class="btn btn-primary" disabled title="{{ __(\'Saving is not available yet\') }}">Save property</button></div>
</form></div>

@endsection
