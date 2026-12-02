@extends('layouts.app')
@section('title', 'Nimbusworks')
@section('meta_description', 'In Manila, Nimbusworks runs Customer Feedback Food as the daily book of the kitchen, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Manila · Restaurant</p>
<h1>Customer Feedback Food</h1>
<p>In Manila, Nimbusworks runs Customer Feedback Food as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbusworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbusworks keeps</h2>
<p class="lede">These six books are the operating record for Customer Feedback Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Feedback Food</h3><p>Ticket, Table, Covers, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Feedback Food</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusworks</h3><p>Money record, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Person, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Feedback Food</h3><p>Supplier, Pack quantity, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusworks</h3><p>Entry, Owner, Severity, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbusworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-feedback-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-feedback-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
