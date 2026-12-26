@extends('layouts.dashboard')
@section('title', 'Promotions | Aqar')
@section('page_name', 'Promotions')
@section('page')
@php
$workspace = 'Landlord';
$roleLabel = 'Landlord';
$navigation = [['label'=>'Overview','url'=>'/landlord','icon'=>'▦'], ['label'=>'My properties','url'=>'/landlord/properties','icon'=>'⌂'], ['label'=>'Bookings','url'=>'/landlord/bookings','icon'=>'▣'], ['label'=>'Prices & services','url'=>'/landlord/pricing','icon'=>'＄'], ['label'=>'Promotions','url'=>'/landlord/promotions','icon'=>'✧'], ['label'=>'Ads','url'=>'/landlord/ads','icon'=>'▣'], ['label'=>'Reviews','url'=>'/landlord/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/landlord/profile','icon'=>'♙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">LANDLORD WORKSPACE</span><h1>Promotions</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="panel">
<div class="panel-heading"><div><h2>Promotions</h2><p class="muted">Manage and review records in your workspace.</p></div><a class="btn btn-primary" href="#">Create new</a></div>
<div class="toolbar"><input placeholder="⌕ Search records…"><select><option>All statuses</option><option>Pending</option><option>Active</option><option>Approved</option></select><select><option>Newest first</option><option>Oldest first</option></select><button class="btn btn-outline btn-sm">Filter</button></div>
<div class="table-scroll"><table class="data-table"><thead><tr><th>OFFER</th><th>PROPERTY</th><th>VALID UNTIL</th><th>DISCOUNT</th><th>STATUS</th><th></th></tr></thead><tbody><tr><td>Winter stay</td><td>Modern city apartment</td><td>Jan 31, 2027</td><td>10%</td><td><span class='status status-success'>Active</span></td><td><a class='row-action' href='#'>•••</a></td></tr></tbody></table></div>
<div class="table-footer"><span>Showing 1–10 of 86 records</span><div class="pagination"><a>‹</a><a class="current">1</a><a>2</a><a>3</a><a>…</a><a>9</a><a>›</a></div></div>
</div>
@endsection
