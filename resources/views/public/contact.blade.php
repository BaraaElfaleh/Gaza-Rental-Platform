@extends('layouts.public')
@section('title', 'Contact us | Aqar')
@section('page')
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow">WE’RE HERE TO HELP</span><h1>Contact us</h1><p>Questions about a listing or your account? Send our team a message.</p></div></section>
<section class="section container"><form class="form-card narrow-form" method="POST" action="/contact">@csrf<label>Your name<input name="name" required></label><label>Email address<input type="email" name="email" required></label><label>Subject<input name="subject"></label><label>Message<textarea name="message" rows="5" required></textarea></label><button class="btn btn-primary">Send message</button></form></section>
@endsection
