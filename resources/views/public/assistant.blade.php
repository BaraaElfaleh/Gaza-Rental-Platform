@extends('layouts.public')
@section('title', 'Aqar AI assistant | Aqar')
@section('page')
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow">SMART PROPERTY SEARCH</span><h1>Aqar AI assistant</h1><p>Describe the home you have in mind and explore matching options.</p></div></section>
<section class="section container"><div class="assistant-page"><div class="chat-window"><div class="chat-top"><span class="bot-avatar">✦</span><div><b>Aqar Assistant</b><small><i class="online-dot"></i> Ready to help</small></div></div><div class="chat-messages" data-chat-messages><div class="chat-reply">Hello! Tell me what kind of property you’re looking for. You can mention location, budget, rental period and amenities.</div></div><form class="chat-compose" data-chat-form><input data-chat-input placeholder="e.g. A furnished 2-bedroom apartment in Gaza…" required><button class="btn btn-primary">Send ➤</button></form><small class="muted">Demo interface only. Connect your AI endpoint and validate search criteria server-side.</small></div></div></section>
@endsection
