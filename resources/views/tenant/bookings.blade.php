@extends('layouts.dashboard')
@section('title', 'My bookings | Aqar')
@section('page_name', 'My bookings')
@section('page')
@php
$workspace = 'Tenant';
$roleLabel = 'Tenant';
$navigation = [['label'=>'Overview','url'=>'/tenant','icon'=>'▦'], ['label'=>'My bookings','url'=>'/tenant/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/tenant/payments','icon'=>'＄'], ['label'=>'Saved properties','url'=>'/tenant/favorites','icon'=>'♡'], ['label'=>'My reviews','url'=>'/tenant/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/tenant/profile','icon'=>'♙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">TENANT WORKSPACE</span><h1>My bookings</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="panel">
<div class="panel-heading"><div><h2>My bookings</h2><p class="muted">Manage and review records in your workspace.</p></div></div>
<div class="toolbar"><input placeholder="⌕ Search records…"><select><option>All statuses</option><option>Pending</option><option>Active</option><option>Approved</option></select><select><option>Newest first</option><option>Oldest first</option></select><button class="btn btn-outline btn-sm">Filter</button></div>
<div class="table-scroll"><table class="data-table"><thead><tr><th>BOOKING</th><th>PROPERTY</th><th>DATES</th><th>TOTAL</th><th>STATUS</th><th></th></tr></thead><tbody><tr><td>#AQ-10482</td><td>Modern city apartment</td><td>Dec 24–30</td><td>$650</td><td><span class='status status-success'>Confirmed</span></td><td><a class='row-action' href='#'>•••</a></td></tr><tr><td>#AQ-10481</td><td>Family garden villa</td><td>Jan 02–08</td><td>$1,200</td><td><span class='status status-pending'>Pending</span></td><td><a class='row-action' href='#'>•••</a></td></tr></tbody></table></div>
<div class="table-footer"><span>Showing 1–10 of 86 records</span><div class="pagination"><a>‹</a><a class="current">1</a><a>2</a><a>3</a><a>…</a><a>9</a><a>›</a></div></div>
</div>
@endsection
