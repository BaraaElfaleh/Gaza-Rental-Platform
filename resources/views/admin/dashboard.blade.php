@extends('layouts.dashboard')
@section('title', 'Admin overview | Aqar')
@section('page_name', 'Admin overview')
@section('page')
@php
$workspace = 'Administration';
$roleLabel = 'Administrator';
$navigation = [['label'=>'Overview','url'=>'/admin','icon'=>'▦'], ['label'=>'Property approvals','url'=>'/admin/properties','icon'=>'⌂'], ['label'=>'Users','url'=>'/admin/users','icon'=>'♙'], ['label'=>'Bookings','url'=>'/admin/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/admin/payments','icon'=>'＄'], ['label'=>'Cities & areas','url'=>'/admin/cities','icon'=>'⌖'], ['label'=>'Sliders','url'=>'/admin/sliders','icon'=>'▤'], ['label'=>'Services','url'=>'/admin/services','icon'=>'✧'], ['label'=>'Rental agents','url'=>'/admin/agents','icon'=>'♧'], ['label'=>'Contact messages','url'=>'/admin/contacts','icon'=>'✉'], ['label'=>'Reports','url'=>'/admin/reports','icon'=>'▥'], ['label'=>'Settings','url'=>'/admin/settings','icon'=>'⚙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">ADMINISTRATOR WORKSPACE</span><h1>Admin overview</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="stats-grid">
<div class="stat-card"><span class="stat-icon violet">⌂</span><small>Total properties</small><strong>248</strong><em>↑ 12.8% this month</em></div>
<div class="stat-card"><span class="stat-icon amber">▣</span><small>Bookings</small><strong>1,284</strong><em>↑ 8.2% this month</em></div>
<div class="stat-card"><span class="stat-icon green">＄</span><small>Total revenue</small><strong>$42,890</strong><em>↑ 14.4% this month</em></div>
<div class="stat-card"><span class="stat-icon blue">◷</span><small>Pending requests</small><strong>18</strong><em class="warning-text">Needs attention</em></div>
</div>

<div class="panel"><div class="panel-heading"><div><h2>Recent activity</h2><p class="muted">The latest updates across your workspace.</p></div><a class="text-link" href="#">View all →</a></div>
<div class="table-scroll"><table class="data-table"><thead><tr><th>REFERENCE</th><th>PROPERTY / USER</th><th>DATE</th><th>AMOUNT</th><th>STATUS</th><th></th></tr></thead><tbody>
<tr><td>#AQ-10482</td><td><b>Modern city apartment</b><small>Tenant: Ahmad Khaled</small></td><td>Dec 24, 2026</td><td>$650</td><td><span class="status status-success">Confirmed</span></td><td><a href="#">•••</a></td></tr>
<tr><td>#AQ-10481</td><td><b>Family garden villa</b><small>Tenant: Sara Omar</small></td><td>Dec 23, 2026</td><td>$1,200</td><td><span class="status status-pending">Pending</span></td><td><a href="#">•••</a></td></tr>
<tr><td>#AQ-10480</td><td><b>Furnished studio</b><small>Tenant: Lina Sami</small></td><td>Dec 22, 2026</td><td>$280</td><td><span class="status status-danger">Cancelled</span></td><td><a href="#">•••</a></td></tr>
</tbody></table></div><div class="table-footer"><span>Showing 1–3 of 128 entries</span><div class="pagination"><a>‹</a><a class="current">1</a><a>2</a><a>3</a><a>…</a><a>12</a><a>›</a></div></div></div>

@endsection
