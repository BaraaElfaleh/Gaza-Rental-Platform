@extends('layouts.dashboard')
@section('title', 'Booking details | Aqar')
@section('page_name', 'Booking details')
@section('page')
@php
$workspace = 'Tenant';
$roleLabel = 'Tenant';
$navigation = [['label'=>'Overview','url'=>'/tenant','icon'=>'▦'], ['label'=>'My bookings','url'=>'/tenant/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/tenant/payments','icon'=>'＄'], ['label'=>'Saved properties','url'=>'/tenant/favorites','icon'=>'♡'], ['label'=>'My reviews','url'=>'/tenant/reviews','icon'=>'☆'], ['label'=>'Profile','url'=>'/tenant/profile','icon'=>'♙']];
@endphp
<div class="page-title-row"><div><span class="eyebrow">TENANT WORKSPACE</span><h1>Booking details</h1><p class="muted">Here’s what’s happening with your account today.</p></div><div class="title-actions">@yield('title_actions')</div></div>
@include('partials.flash')

<div class="detail-layout"><div class="panel"><div class="panel-heading"><div><h2>Booking #AQ-10482</h2><p class="muted">Created on December 24, 2026</p></div><span class="status status-success">Confirmed</span></div>
<div class="timeline"><div class="timeline-item done"><b>Request submitted</b><small>Dec 24, 2026 · 10:20 AM</small></div><div class="timeline-item done"><b>Landlord confirmed</b><small>Dec 24, 2026 · 11:05 AM</small></div><div class="timeline-item done"><b>Payment recorded</b><small>Dec 24, 2026 · 11:32 AM</small></div><div class="timeline-item"><b>Stay completed</b><small>Pending</small></div></div>
<h3>Booking information</h3><div class="detail-stats"><span>Start date <b>Dec 24, 2026</b></span><span>End date <b>Dec 30, 2026</b></span><span>Rental period <b>Monthly</b></span></div></div>
<aside class="booking-card"><h2>Payment summary</h2><div class="summary-line"><span>Rental price</span><b>$650.00</b></div><div class="summary-line"><span>Additional services</span><b>$0.00</b></div><div class="summary-line"><span>Discount</span><b>-$0.00</b></div><hr><div class="summary-line total"><span>Total</span><b>$650.00</b></div><a href="/tenant/payments" class="btn btn-outline btn-block">View payment record</a></aside></div>

@endsection
