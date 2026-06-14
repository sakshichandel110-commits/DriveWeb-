@extends('layouts.app')
@section('title', 'Safety — UEY')
@section('description', 'Safety is the foundation of every UEY ride. Verified drivers, monitored vehicles, 24/7 emergency support.')

@section('content')

<section class="hero" style="height:80vh; min-height: 560px;">
  <video autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1920&q=80">
    <source src="https://cdn.coverr.co/videos/coverr-driving-in-the-city-3041/1080p.mp4" type="video/mp4">
  </video>
  <div class="hero-content">
    <h1>Safety, from the first tap to the front door.</h1>
    <p>Every UEY ride is monitored, recorded and supported by our 24/7 Safety Operations Centre.</p>
  </div>
</section>

<section class="container reveal" id="standards">
  <div class="section-eyebrow">Safety overview</div>
  <h2 class="section-title">The strictest safety standard in UK ride-hailing.</h2>
  <div class="grid-3" style="margin-top: 56px;">
    <div><div style="font-size: 64px; font-weight: 300; color: var(--accent);">99.97%</div><div style="color: var(--ink-soft); margin-top: 6px;">Incident-free rides in 2024</div></div>
    <div><div style="font-size: 64px; font-weight: 300; color: var(--accent);">12s</div><div style="color: var(--ink-soft); margin-top: 6px;">Average SOS response time</div></div>
    <div><div style="font-size: 64px; font-weight: 300; color: var(--accent);">24/7</div><div style="color: var(--ink-soft); margin-top: 6px;">Live safety team in Birmingham</div></div>
  </div>
</section>

<section class="container reveal" id="drivers">
  <div class="grid-2">
    <div><img src="https://images.unsplash.com/photo-1556122071-e404eaedb77f?auto=format&fit=crop&w=1400&q=80" alt="" style="border-radius:16px;"></div>
    <div>
      <div class="section-eyebrow">Driver verification</div>
      <h2 class="section-title">Every driver. Every quarter. Re-checked.</h2>
      <p class="section-lead">Enhanced DBS, advanced driving assessment, in-person interview, quarterly re-verification. We turn away 71% of applicants. That's the point.</p>
    </div>
  </div>
</section>

<section class="container reveal" id="monitoring">
  <div class="grid-2">
    <div>
      <div class="section-eyebrow">Vehicle monitoring</div>
      <h2 class="section-title">Every car is a connected car.</h2>
      <p class="section-lead">Dual dashcams, automatic incident detection, tyre-pressure monitoring and a mandatory pre-shift vehicle check signed off in-app. If a UEY vehicle isn't road-perfect, it doesn't start its shift.</p>
    </div>
    <div><img src="https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=1400&q=80" alt="" style="border-radius:16px;"></div>
  </div>
</section>

<section class="container reveal" id="emergency">
  <div class="grid-2">
    <div><img src="https://images.unsplash.com/photo-1592853598064-44c1f6c0bf07?auto=format&fit=crop&w=1400&q=80" alt="" style="border-radius:16px;"></div>
    <div>
      <div class="section-eyebrow">Emergency support</div>
      <h2 class="section-title">A real person. In 12 seconds.</h2>
      <p class="section-lead">Tap the in-app SOS and you are connected to a trained operator who already has your live location, vehicle details and emergency contacts on screen.</p>
    </div>
  </div>
</section>

<section class="container reveal" id="reports">
  <div class="section-eyebrow">FAQ</div>
  <h2 class="section-title">Safety questions, answered.</h2>
  <div style="margin-top: 40px;">
    <details class="faq-item"><summary>How are drivers vetted?</summary><p>Enhanced DBS check, full driving-licence audit (10 years), advanced driving assessment by an IAM RoadSmart examiner, in-person interview, and quarterly background re-checks.</p></details>
    <details class="faq-item"><summary>What happens if I press SOS?</summary><p>You are connected to a trained operator in our Birmingham Safety Operations Centre within 12 seconds on average. They already have your live GPS, vehicle and driver details, and emergency contacts.</p></details>
    <details class="faq-item"><summary>Are rides recorded?</summary><p>Every UEY vehicle has dual dashcams. Footage is encrypted on-device and only accessed in the event of a reported incident, with full audit trail.</p></details>
    <details class="faq-item"><summary>Can I share my trip?</summary><p>Yes — one tap in the app sends a live, read-only link to anyone in your contacts. They see the driver, vehicle, route and ETA in real time.</p></details>
  </div>
</section>

@endsection
