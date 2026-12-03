@extends('layouts.app')
@section('title', 'Quarryloft')
@section('meta_description', 'Quarryloft\'s Multi Garage Manager is the automotive record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Toronto · Automotive</p>
<h1>Multi Garage Manager</h1>
<p>Quarryloft\'s Multi Garage Manager is the automotive record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarryloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarryloft keeps</h2>
<p class="lede">These six books are the operating record for Multi Garage Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Garage Manager</h3><p>Job card, Plate, Due, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Garage Manager</h3><p>Account, Contact, Due, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarryloft</h3><p>Payer, Paid, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Toronto</h3><p>Role title, Review, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Garage Manager</h3><p>Supplier SKU, Pack quantity, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarryloft</h3><p>Owner, Follow up, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarryloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-garage-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-garage-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
