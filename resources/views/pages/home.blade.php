@extends('layouts.app')
@section('title', 'Stoneforge')
@section('meta_description', 'Serial Number Manager at Stoneforge is how a Cairo plant opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Cairo · Manufacturing</p>
<h1>Serial Number Manager</h1>
<p>Serial Number Manager at Stoneforge is how a Cairo plant opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Stoneforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Stoneforge keeps</h2>
<p class="lede">These six books are the operating record for Serial Number Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Serial Number Manager</h3><p>Work order, Batch, Good quantity, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Serial Number Manager</h3><p>Account, Contact, City, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Stoneforge</h3><p>Payer, Due, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Cairo</h3><p>Role title, Hourly rate, Hired, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Serial Number Manager</h3><p>Item, Pack quantity, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Stoneforge</h3><p>Location, Follow up, Closed, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Stoneforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@serial-number-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@serial-number-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
