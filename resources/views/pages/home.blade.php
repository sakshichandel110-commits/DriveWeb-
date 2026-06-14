@extends('layouts.app')
@section('title', 'UEY — The Premium Mobility Service')
@section('description', 'UEY is the premium mobility service across the United Kingdom. Book a ride, track your driver in real time, and arrive in style.')

@section('content')

{{-- HERO --}}
{{-- HERO --}}
<section class="hero" style="position:relative; overflow:hidden; min-height:520px;">
  <video autoplay muted loop playsinline preload="metadata" poster="https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=1920&q=80" style="position:absolute; top:50%; left:50%; width:100%; height:100%; transform:translate(-50%,-50%); object-fit:cover;">
    <source src="{{ asset('assets/videos/hero.mp4') }}" type="video/mp4">
    Your browser does not support the video tag.
  </video>
  <div class="hero-overlay" style="position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0.25), rgba(0,0,0,0.55)); z-index:1;"></div>
  <div class="hero-content" style="position:relative; z-index:2; padding:88px 24px; max-width:980px; margin:0 auto; text-align:center; color:#fff;">
    <h1 style="font-size:42px; line-height:1.05; margin-bottom:18px; text-shadow:0 6px 20px rgba(0,0,0,0.6);">The premium mobility service for the United Kingdom.</h1>
    <p style="font-size:18px; margin-bottom:28px; color:rgba(255,255,255,0.9); max-width:760px; margin-left:auto; margin-right:auto;">From central London to the Scottish Highlands — UEY moves you with the calm, precision and care of a private chauffeur.</p>
    <div class="hero-cta">
      <a href="#download" class="btn btn-light" style="margin-right:12px;">Download App</a>
      <a href="#book" class="btn btn-ghost" style="color:#fff; border-color: rgba(255,255,255,0.4);">Book a Ride</a>
    </div>
  </div>
</section>

{{-- WHY UEY --}}
<section class="container reveal">
  <div class="section-eyebrow">Why UEY</div>
  <h2 class="section-title">Built for people who value their time.</h2>
  <div class="grid-3">
    <div class="card">
      <div class="card-image"><img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=1200&q=80" alt="Premium vehicles"></div>
      <div class="card-body">
        <h3>A premium fleet, always</h3>
        <p>Every UEY vehicle is a late-model executive saloon, valeted between every ride and equipped with on-board Wi-Fi.</p>
      </div>
    </div>
    <div class="card">
      <div class="card-image"><img src="https://images.unsplash.com/photo-1556122071-e404eaedb77f?auto=format&fit=crop&w=1200&q=80" alt="Vetted drivers"></div>
      <div class="card-body">
        <h3>Professionally vetted drivers</h3>
        <p>Background-checked, advanced-trained chauffeurs who know the city — and how to disappear into the background.</p>
      </div>
    </div>
    <div class="card">
      <div class="card-image"><img src="https://images.unsplash.com/photo-1611174743420-3d7df880ce32?auto=format&fit=crop&w=1200&q=80" alt="Smart routing"></div>
      <div class="card-body">
        <h3>Routing that actually thinks</h3>
        <p>Our AI dispatch matches you to the nearest car in seconds and re-routes live around traffic, closures and weather.</p>
      </div>
    </div>
  </div>
</section>

<hr class="divider container">

{{-- HOW IT WORKS --}}
<section class="container reveal" id="how">
  <div class="section-eyebrow">How it works</div>
  <h2 class="section-title">Three taps. One journey.</h2>
  <div class="grid-3">
    <div class="card">
      <div class="card-image"><img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=1200&q=80" alt="Book a ride"></div>
      <div class="card-body">
        <h3>1 · Book your ride</h3>
        <p>Pick a vehicle class, set your pickup and destination, and confirm. Fixed-fare quotes — no surge nonsense.</p>
      </div>
    </div>
    <div class="card">
      <div class="card-image"><img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1200&q=80" alt="Track driver"></div>
      <div class="card-body">
        <h3>2 · Track your driver</h3>
        <p>Watch your chauffeur approach in real time, share the trip with a loved one, and message the driver in-app.</p>
      </div>
    </div>
    <div class="card">
      <div class="card-image"><img src="https://images.unsplash.com/photo-1494522855154-9297ac14b55f?auto=format&fit=crop&w=1200&q=80" alt="Arrive"></div>
      <div class="card-body">
        <h3>3 · Arrive in style</h3>
        <p>Step out, walk in. Receipt and rating land on your phone before the door closes behind you.</p>
      </div>
    </div>
  </div>
</section>

{{-- FULL-WIDTH VIDEO BAND --}}
<section class="video-band" style="padding:0;">
  <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1494522855154-9297ac14b55f?auto=format&fit=crop&w=1920&q=80">
    <source src="https://cdn.coverr.co/videos/coverr-driving-in-the-city-3041/1080p.mp4" type="video/mp4">
  </video>
  <div class="content">
    <h2>Moving the United&nbsp;Kingdom, mile by mile.</h2>
  </div>
</section>

{{-- INTERACTIVE UK COVERAGE MAP --}}
<section class="coverage" id="coverage">
  <div class="container reveal">
    <div class="section-eyebrow">Where we operate</div>
    <h2 class="section-title">Live in ten cities. And counting.</h2>
    <p class="section-lead">From the Thames to the Clyde, UEY operates a dedicated fleet in every major UK metro. Tap a pin to explore the city.</p>

    <div id="uk-map-app"></div>
  </div>
</section>

{{-- APP SHOWCASE --}}
<section class="app-showcase" id="download">
  <div class="container reveal">
    <div class="grid-2">
      <div>
        <div class="section-eyebrow">Mobile app</div>
        <h2 class="section-title">UEY, in your pocket.</h2>
        <p class="section-lead">Designed for one-hand use. Built for the way Britain actually travels.</p>
        <div class="hero-cta">
          <a href="#" class="btn btn-light">Download for iOS</a>
          <a href="#" class="btn btn-ghost" style="color:#fff; border-color:rgba(255,255,255,0.3);">Get it on Android</a>
        </div>
      </div>
      <div class="phones">
        <div class="phone-card"><img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?auto=format&fit=crop&w=900&q=80" alt="UEY iOS app"></div>
        <div class="phone-card" style="margin-top: 48px;"><img src="https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=900&q=80" alt="UEY Android app"></div>
      </div>
    </div>
  </div>
</section>

{{-- SAFETY OVERVIEW --}}
<section class="container reveal">
  <div class="grid-2">
    <div>
      <div class="section-eyebrow">Safety</div>
      <h2 class="section-title">Safety isn't a feature. It's the foundation.</h2>
      <p class="section-lead">Every UEY ride is monitored end-to-end by our 24/7 Safety Operations team in Birmingham. Vehicles are equipped with dual dashcams, automatic incident detection and SOS that connects you to a real person in under 12 seconds.</p>
      <div class="grid-3" style="margin-top: 48px;">
        <div><div style="font-size: 48px; font-weight: 300; color: var(--accent);">99.97%</div><div style="color: var(--ink-soft); margin-top: 6px;">Incident-free rides</div></div>
        <div><div style="font-size: 48px; font-weight: 300; color: var(--accent);">12s</div><div style="color: var(--ink-soft); margin-top: 6px;">Avg. SOS response</div></div>
        <div><div style="font-size: 48px; font-weight: 300; color: var(--accent);">100%</div><div style="color: var(--ink-soft); margin-top: 6px;">Background-checked drivers</div></div>
      </div>
    </div>
    <div>
      <img src="https://www.zurich.ie/-/media/project/zurichie/zurichmainsite/blog/20241007-car-safety/woman-driving-car-wit-seat-belt-on-700x400.jpg" alt="UEY safety operations" style="border-radius: 16px;">
    </div>
  </div>
</section>

{{-- PROMOTIONAL VIDEO --}}
<section class="video-band">
  <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1920&q=80">
    <source src="https://cdn.coverr.co/videos/coverr-aerial-of-a-city-7081/1080p.mp4" type="video/mp4">
  </video>
  <div class="content">
    <h2>The story of how Britain moves — told 80,000 times a day.</h2>
  </div>
</section>

{{-- TESTIMONIALS --}}
<section class="testimonials">
  <div class="container reveal">
    <div class="section-eyebrow">Riders</div>
    <h2 class="section-title">What people are saying.</h2>
    <div class="t-slider">
      <div class="t-card">
        <p class="quote">"I switched my entire client travel over to UEY last quarter. Punctual, immaculate cars, and the app is the calmest thing on my phone."</p>
        <div class="t-author">
          <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=200&q=80" alt="">
          <div><div class="name">Amelia Hart</div><div class="role">Partner, Hart & Co. — London</div></div>
        </div>
      </div>
      <div class="t-card">
        <p class="quote">"The Edinburgh drivers actually know the city. After three years of bad rides, that alone is worth it."</p>
        <div class="t-author">
          <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80" alt="">
          <div><div class="name">James MacLeod</div><div class="role">Frequent flyer — Edinburgh</div></div>
        </div>
      </div>
      <div class="t-card">
        <p class="quote">"The safety features are the reason my teenage daughter is allowed to use it at all. Live tracking + the SOS button = peace of mind."</p>
        <div class="t-author">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80" alt="">
          <div><div class="name">Priya Sharma</div><div class="role">Parent — Manchester</div></div>
        </div>
      </div>
      <div class="t-card">
        <p class="quote">"Booked one in Cardiff at 2am after a delayed flight. Driver was waiting at arrivals with my name on a card. Old-school service in a new-school app."</p>
        <div class="t-author">
          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80" alt="">
          <div><div class="name">Daniel O'Connor</div><div class="role">Consultant — Cardiff</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="cta-band">
  <div class="container">
    <h2 class="section-title">Ready when you are.</h2>
    <p class="section-lead" style="margin-left:auto; margin-right:auto; color: rgba(255,255,255,0.7);">Download the UEY app or book your first ride from the web.</p>
    <div class="hero-cta">
      <a href="#" class="btn btn-light">Download App</a>
      <a href="#" class="btn btn-ghost" style="color:#fff; border-color: rgba(255,255,255,0.4);">Book a Ride</a>
    </div>
  </div>
</section>

@push('scripts')
<script>window.UEY_CITIES = @json($cities);</script>
<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script src="{{ asset('assets/js/uk-map.js') }}?v=1"></script>
@endpush

@endsection
