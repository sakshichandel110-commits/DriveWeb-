@extends('layouts.app')
@section('title', 'Rides — UEY')
@section('description', 'Premium ride-hailing across the United Kingdom. Executive, XL and accessible vehicles, fixed-fare quotes, instant booking.')

@section('content')

<section class="page-header">
  <div class="container">
    <div class="page-eyebrow">Rides</div>
    <h1>The United Kingdom's premium ride-hailing service.</h1>
    <p class="page-lead">Executive saloons, XL six-seaters and fully accessible vehicles — booked in seconds, driven by vetted professionals.</p>
  </div>
</section>

<section class="video-band" style="padding:0;">
  <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=1920&q=80">
    <source src="https://cdn.coverr.co/videos/coverr-driving-through-london-at-night-7053/1080p.mp4" type="video/mp4">
  </video>
  <div class="content">
    <h2>Designed around the rider.</h2>
  </div>
</section>

<section class="container reveal">
  <div class="grid-2">
    <div>
      <div class="section-eyebrow">Our service</div>
      <h2 class="section-title">Three ways to travel. One standard.</h2>
      <p class="section-lead">Whether you're heading to a boardroom in the City, a wedding in the Cotswolds or a flight from Heathrow, UEY has the right vehicle, the right driver and the right price — guaranteed.</p>
    </div>
    <div><img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=80" alt="UEY executive saloon" style="border-radius: 16px;"></div>
  </div>
</section>

<section class="container reveal" id="how">
  <div class="section-eyebrow">How it works</div>
  <h2 class="section-title">Book, track, arrive.</h2>
  <div class="grid-3">
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><h3>1. Book</h3><p>Open the app, set your destination, pick a vehicle class, confirm.</p></div></div>
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><h3>2. Track</h3><p>Watch your driver in real time and share your live trip with anyone.</p></div></div>
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1494522855154-9297ac14b55f?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><h3>3. Arrive</h3><p>Step out and walk in. Receipt and rating handled automatically.</p></div></div>
  </div>
</section>

<section class="container reveal" id="pricing">
  <div class="section-eyebrow">Pricing</div>
  <h2 class="section-title">Fixed fares. Always.</h2>
  <div class="pricing-grid">
    <div class="price-card">
      <h3 style="font-size:22px; font-weight:500;">UEY Executive</h3>
      <div class="price">£18<span style="font-size:18px; color: var(--ink-soft);">/avg ride</span></div>
      <ul>
        <li>Mercedes E-Class or equivalent</li>
        <li>Up to 3 passengers</li>
        <li>Bottled water on board</li>
        <li>On-board Wi-Fi</li>
      </ul>
      <a href="#" class="btn btn-ghost">Book Executive</a>
    </div>
    <div class="price-card featured">
      <h3 style="font-size:22px; font-weight:500;">UEY XL</h3>
      <div class="price">£28<span style="font-size:18px; opacity:.7;">/avg ride</span></div>
      <ul>
        <li>Mercedes V-Class or equivalent</li>
        <li>Up to 6 passengers</li>
        <li>Generous luggage capacity</li>
        <li>Airport meet & greet</li>
      </ul>
      <a href="#" class="btn btn-light">Book XL</a>
    </div>
    <div class="price-card">
      <h3 style="font-size:22px; font-weight:500;">UEY Access</h3>
      <div class="price">£18<span style="font-size:18px; color: var(--ink-soft);">/avg ride</span></div>
      <ul>
        <li>Wheelchair-accessible vehicle</li>
        <li>Trained assistance driver</li>
        <li>No surcharge</li>
        <li>Priority dispatch</li>
      </ul>
      <a href="#" class="btn btn-ghost">Book Access</a>
    </div>
  </div>
</section>

<section class="app-showcase" id="app">
  <div class="container reveal">
    <div class="grid-2">
      <div>
        <div class="section-eyebrow">Mobile app</div>
        <h2 class="section-title">The fastest way to book.</h2>
        <p class="section-lead">One-handed booking, saved destinations, business profiles and family group accounts.</p>
        <div class="hero-cta">
          <a href="#" class="btn btn-light">Download for iOS</a>
          <a href="#" class="btn btn-ghost" style="color:#fff; border-color: rgba(255,255,255,0.3);">Get it on Android</a>
        </div>
      </div>
      <div class="phones">
        <div class="phone-card"><img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?auto=format&fit=crop&w=900&q=80" alt=""></div>
        <div class="phone-card" style="margin-top:48px;"><img src="https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=900&q=80" alt=""></div>
      </div>
    </div>
  </div>
</section>

@endsection
