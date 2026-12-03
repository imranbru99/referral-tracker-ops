@extends('layouts.app')
@section('title', 'Driftandco')
@section('meta_description', 'In Mexico City, Driftandco runs Referral Tracker as the daily book of the clinic, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Healthcare</p>
<h1>Referral Tracker</h1>
<p>In Mexico City, Driftandco runs Referral Tracker as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftandco keeps</h2>
<p class="lede">These six books are the operating record for Referral Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Referral Tracker</h3><p>Chart, Clinician, Fee, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Referral Tracker</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftandco</h3><p>Reference, Approved, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Station, Review, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Referral Tracker</h3><p>Supplier SKU, Next delivery, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftandco</h3><p>Witness, Minutes, Cost impact, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@referral-tracker-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@referral-tracker-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
