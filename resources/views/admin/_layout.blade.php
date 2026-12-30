@php
$workspace = 'Administrator';
$roleLabel = 'Administrator';
$navigation = [['label'=>'Overview','url'=>'/admin','icon'=>'▦'], ['label'=>'Property approvals','url'=>'/admin/properties','icon'=>'⌂'], ['label'=>'Users','url'=>'/admin/users','icon'=>'♙'], ['label'=>'Bookings','url'=>'/admin/bookings','icon'=>'▣'], ['label'=>'Payments','url'=>'/admin/payments','icon'=>'＄'], ['label'=>'Cities & areas','url'=>'/admin/cities','icon'=>'⌖'], ['label'=>'Sliders','url'=>'/admin/sliders','icon'=>'▤'], ['label'=>'Services','url'=>'/admin/services','icon'=>'✧'], ['label'=>'Rental agents','url'=>'/admin/agents','icon'=>'♧'], ['label'=>'Contact messages','url'=>'/admin/contacts','icon'=>'✉'], ['label'=>'Reports','url'=>'/admin/reports','icon'=>'▥'], ['label'=>'Settings','url'=>'/admin/settings','icon'=>'⚙']];
@endphp
@extends('layouts.dashboard', compact('workspace', 'roleLabel', 'navigation'))
@section('page')
<div class="page-title-row"><div><h1>@yield('page_name')</h1></div></div>
@include('partials.flash')
<div class="panel">@yield('panel')</div>
@endsection
