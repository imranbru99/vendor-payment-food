@extends('layouts.app')
@section('title', 'Fielddesk')
@section('meta_description', 'Vendor Payment Food at Fielddesk is how a Paris kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Restaurant</p>
<h1>Vendor Payment Food</h1>
<p>Vendor Payment Food at Fielddesk is how a Paris kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fielddesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fielddesk keeps</h2>
<p class="lede">These six books are the operating record for Vendor Payment Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Vendor Payment Food</h3><p>Ticket, Table, Covers, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Vendor Payment Food</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fielddesk</h3><p>Money record, Due, Paid, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Phone, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Vendor Payment Food</h3><p>Supplier, Last cost, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fielddesk</h3><p>Entry, Location, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fielddesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@vendor-payment-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@vendor-payment-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
