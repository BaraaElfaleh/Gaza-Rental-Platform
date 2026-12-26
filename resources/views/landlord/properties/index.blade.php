@extends('layouts.dashboard')
@section('title', 'My properties | Aqar')
@section('page_name', 'My properties')
@section('page')
@php
$workspace = 'Landlord';
$roleLabel = 'Landlord';
$navigation = [['label'=>'Overview','url'=>'/landlord','icon'=>'▦'], ['label'=>'My properties','url'=>'/landlord/properties','icon'=>'⌂'], ['label'=>'Bookings','url'=>'/landlord/bookings','icon'=>'▣'], ['label'=>'Prices & services','url'=>'/landlord/pricing','icon'=>'＄'], ['label'=>'Promotions','url'=>'/landlord/promotions','icon'=>'✧'], ['label'=>'Ads','url'=>'/landlord/ads','icon'=>'▣'], ['label'=>'Reviews','url'=>'/landlord/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/landlord/profile','icon'=>'♙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">LANDLORD WORKSPACE</span><h1>My properties</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="panel">
<div class="panel-heading"><div><h2>My properties</h2><p class="muted">Manage and review records in your workspace.</p></div><a class="btn btn-primary" href="#">Add property</a></div>
<div class="toolbar"><input placeholder="⌕ Search records…"><select><option>All statuses</option><option>Pending</option><option>Active</option><option>Approved</option></select><select><option>Newest first</option><option>Oldest first</option></select><button class="btn btn-outline btn-sm">Filter</button></div>
<div class="table-scroll"><table class="data-table"><thead><tr><th>PROPERTY</th><th>TYPE</th><th>PRICE</th><th>BOOKINGS</th><th>STATUS</th><th></th></tr></thead><tbody><tr><td><b>Modern city apartment</b><small>Gaza · 2 bedrooms</small></td><td>Apartment</td><td>$650 / mo</td><td>12</td><td><span class='status status-success'>Published</span></td><td><a class='row-action' href='#'>•••</a></td></tr><tr><td><b>Family garden villa</b><small>Deir al-Balah · 4 bedrooms</small></td><td>Villa</td><td>$1,200 / mo</td><td>4</td><td><span class='status status-pending'>Under review</span></td><td><a class='row-action' href='#'>•••</a></td></tr></tbody></table></div>
<div class="table-footer"><span>Showing 1–10 of 86 records</span><div class="pagination"><a>‹</a><a class="current">1</a><a>2</a><a>3</a><a>…</a><a>9</a><a>›</a></div></div>
</div>
@endsection
