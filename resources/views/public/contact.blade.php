@extends('layouts.public')
@section('title', 'Contact us | Aqar')
@section('page')
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow">WE’RE HERE TO HELP</span><h1>Contact us</h1><p>Questions about a listing or your account? Send our team a message.</p></div></section>
<section class="section container"><div class="form-card narrow-form"><p>{{ __('Email us at') }}</p><a class="btn btn-primary" href="mailto:hello@aqar.example">hello@aqar.example</a></div></section>
@endsection
