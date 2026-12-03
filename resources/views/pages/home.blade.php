@extends('layouts.app')
@section('title', 'Stonegate')
@section('meta_description', 'Client Portal Professional at Stonegate is how a Dublin office opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Professional services</p>
<h1>Client Portal Professional</h1>
<p>Client Portal Professional at Stonegate is how a Dublin office opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Stonegate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Stonegate keeps</h2>
<p class="lede">These six books are the operating record for Client Portal Professional. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Portal Professional</h3><p>Matter, Client, Handler, Balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Portal Professional</h3><p>Account, Contact, Reference, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Stonegate</h3><p>Money record, Tax, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Person, Hours this week, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Portal Professional</h3><p>Supplier, Preferred, Supplier contact, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Stonegate</h3><p>Owner, Location, Severity, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Stonegate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-portal-professional.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-portal-professional.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
