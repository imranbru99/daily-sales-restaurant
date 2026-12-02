@extends('layouts.app')
@section('title', 'Orchardworks')
@section('meta_description', 'Orchardworks keeps Daily Sales Restaurant on one screen so a restaurant team in Sydney can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Restaurant</p>
<h1>Daily Sales Restaurant</h1>
<p>Orchardworks keeps Daily Sales Restaurant on one screen so a restaurant team in Sydney can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardworks keeps</h2>
<p class="lede">These six books are the operating record for Daily Sales Restaurant. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Daily Sales Restaurant</h3><p>Ticket, Table, Covers, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Daily Sales Restaurant</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardworks</h3><p>Money record, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Person, Hourly rate, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Daily Sales Restaurant</h3><p>Supplier, Pack quantity, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardworks</h3><p>Entry, Owner, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@daily-sales-restaurant.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@daily-sales-restaurant.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
