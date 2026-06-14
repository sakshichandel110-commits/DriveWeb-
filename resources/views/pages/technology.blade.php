@extends('layouts.app')
@section('title', 'Technology — UEY')
@section('description', 'AI dispatch, smart routing, real-time tracking and fleet intelligence — the technology behind every UEY ride.')

@section('content')

<section class="page-header">
  <div class="container">
    <div class="page-eyebrow">Technology</div>
    <h1>Engineered for the way Britain moves.</h1>
    <p class="page-lead">A purpose-built dispatch platform, a custom routing engine, and a fleet of connected vehicles — all working together so your ride simply arrives.</p>
  </div>
</section>

<section class="video-band" style="padding:0;">
  <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1920&q=80">
    <source src="https://cdn.coverr.co/videos/coverr-server-room-7060/1080p.mp4" type="video/mp4">
  </video>
  <div class="content">
    <h2>Every ride, optimised in real time.</h2>
  </div>
</section>

<section class="container reveal" id="ai">
  <div class="grid-2">
    <div><img src="https://images.unsplash.com/photo-1581090464777-f3220bbe1b8b?auto=format&fit=crop&w=1400&q=80" alt="" style="border-radius:16px;"></div>
    <div>
      <div class="section-eyebrow">AI routing</div>
      <h2 class="section-title">A routing engine trained on Britain's roads.</h2>
      <p class="section-lead">Our model is trained on more than 18 million completed UK trips. It accounts for school-run patterns, match-day traffic, weather, roadworks and even London's congestion charge — adjusting your driver's route every 4 seconds.</p>
    </div>
  </div>
</section>

<section class="container reveal" id="dispatch">
  <div class="grid-2">
    <div>
      <div class="section-eyebrow">Smart dispatch</div>
      <h2 class="section-title">Matched in milliseconds.</h2>
      <p class="section-lead">When you tap book, UEY evaluates every nearby driver against 14 signals — proximity, vehicle class, driver rating, fuel state, traffic — and picks the perfect car. The average matching time is 380 milliseconds.</p>
    </div>
    <div><img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1400&q=80" alt="" style="border-radius:16px;"></div>
  </div>
</section>

<section class="container reveal" id="tracking">
  <div class="grid-2">
    <div><img src="https://images.unsplash.com/photo-1611174743420-3d7df880ce32?auto=format&fit=crop&w=1400&q=80" alt="" style="border-radius:16px;"></div>
    <div>
      <div class="section-eyebrow">Real-time tracking</div>
      <h2 class="section-title">See your driver. Share your journey.</h2>
      <p class="section-lead">Sub-second GPS updates with on-device Kalman filtering mean your driver's blue dot doesn't jitter — it moves like the car does. Share live trips with a tap.</p>
    </div>
  </div>
</section>

<section class="video-band" id="fleet">
  <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1920&q=80">
    <source src="https://cdn.coverr.co/videos/coverr-aerial-of-a-city-7081/1080p.mp4" type="video/mp4">
  </video>
  <div class="content">
    <h2>3,400 vehicles. One nervous system.</h2>
  </div>
</section>

<section class="container reveal" id="app-tech">
  <div class="section-eyebrow">Mobile app technology</div>
  <h2 class="section-title">Native iOS. Native Android. Identical experience.</h2>
  <div class="grid-3">
    <div class="card"><div class="card-body"><h3>Edge ETA</h3><p>ETA computation runs on the device for instant feedback, then reconciles with our servers.</p></div></div>
    <div class="card"><div class="card-body"><h3>Offline-first</h3><p>Book a ride on the Tube — the request queues and fires the moment you have signal again.</p></div></div>
    <div class="card"><div class="card-body"><h3>Biometric pay</h3><p>Face ID, Touch ID and fingerprint approve every ride. Card details never leave Apple Pay or Google Pay.</p></div></div>
  </div>
</section>

@endsection
