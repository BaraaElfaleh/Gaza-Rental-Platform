@extends('layouts.dashboard')
@section('title', 'Contact messages | Aqar')
@section('page_name', 'Contact messages')
@section('page')
@php
$workspace = 'Administrator';
$roleLabel = 'Administrator';
$navigation = [['label'=>'Overview','url'=>'/admin','icon'=>'▦'], ['label'=>'Property approvals','url'=>'/admin/properties','icon'=>'⌂'], ['label'=>'Users','url'=>'/admin/users','icon'=>'♙'], ['label'=>'Bookings','url'=>'/admin/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/admin/payments','icon'=>'＄'], ['label'=>'Cities & areas','url'=>'/admin/cities','icon'=>'⌖'], ['label'=>'Sliders','url'=>'/admin/sliders','icon'=>'▤'], ['label'=>'Services','url'=>'/admin/services','icon'=>'✧'], ['label'=>'Rental agents','url'=>'/admin/agents','icon'=>'♧'], ['label'=>'Contact messages','url'=>'/admin/contacts','icon'=>'✉'], ['label'=>'Reports','url'=>'/admin/reports','icon'=>'▥'], ['label'=>'Settings','url'=>'/admin/settings','icon'=>'⚙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">ADMINISTRATOR WORKSPACE</span><h1>Contact messages</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="panel">
<div class="panel-heading"><div><h2>Contact messages</h2><p class="muted">Manage and review records in your workspace.</p></div></div>
<div class="toolbar"><input placeholder="⌕ Search records…"><select><option>All statuses</option><option>Pending</option><option>Active</option><option>Approved</option></select><select><option>Newest first</option><option>Oldest first</option></select><button class="btn btn-outline btn-sm">Filter</button></div>
<div class="table-scroll"><table class="data-table"><thead><tr><th>SENDER</th><th>SUBJECT</th><th>RECEIVED</th><th>STATUS</th><th></th></tr></thead><tbody><tr><td><b>Rana Ali</b><small>rana@example.com</small></td><td>Property inquiry</td><td>Dec 24, 2026</td><td><span class='status status-pending'>Unread</span></td><td><a class='row-action' href='#'>•••</a></td></tr><tr><td><b>Samir Omar</b><small>samir@example.com</small></td><td>Account support</td><td>Dec 23, 2026</td><td><span class='status status-success'>Replied</span></td><td><a class='row-action' href='#'>•••</a></td></tr></tbody></table></div>
<div class="table-footer"><span>Showing 1–10 of 86 records</span><div class="pagination"><a>‹</a><a class="current">1</a><a>2</a><a>3</a><a>…</a><a>9</a><a>›</a></div></div>
</div>
@endsection
