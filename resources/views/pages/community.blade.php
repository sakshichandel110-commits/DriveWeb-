@extends('layouts.app')
@section('title', 'Community — UEY')
@section('description', 'News, events, blogs, case studies and resources from UEY.')

@section('content')

<section class="page-header">
  <div class="container">
    <div class="page-eyebrow">Community</div>
    <h1>The road, in our own words.</h1>
    <p class="page-lead">News from UEY, stories from our riders and drivers, and ideas about the future of UK transport.</p>
  </div>
</section>

<section class="container reveal" id="news">
  <div class="section-eyebrow">Latest news</div>
  <h2 class="section-title">What's happening at UEY.</h2>
  <div class="grid-3">
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">News · 14 Jun 2026</div><h3>UEY launches in Belfast</h3><p>Northern Ireland becomes the tenth UK market, with a dedicated 90-vehicle fleet.</p></div></div>
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1611174743420-3d7df880ce32?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">News · 02 Jun 2026</div><h3>50% of London fleet now fully electric</h3><p>Our zero-emission milestone, four years ahead of schedule.</p></div></div>
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1556122071-e404eaedb77f?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">News · 18 May 2026</div><h3>Driver pay raise across all UK markets</h3><p>UEY drivers will earn an average of £18.50/hour after expenses from July.</p></div></div>
  </div>
</section>

<section class="container reveal" id="events">
  <div class="section-eyebrow">Events</div>
  <h2 class="section-title">Where to find us.</h2>
  <div class="grid-3">
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">22 Jul · London</div><h3>UK Mobility Summit 2026</h3><p>Our CTO Marcus Adeyemi speaks on AI dispatch at scale.</p></div></div>
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">10 Aug · Edinburgh</div><h3>Edinburgh Festival Fringe — Ride Lounge</h3><p>Drop in to our pop-up rider lounge on George Street.</p></div></div>
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80" alt=""></div><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">18 Sep · Manchester</div><h3>UEY Driver Awards 2026</h3><p>Celebrating the chauffeurs who define our service.</p></div></div>
  </div>
</section>

<section class="container reveal" id="cases">
  <div class="section-eyebrow">Case studies</div>
  <h2 class="section-title">UEY at work.</h2>
  <div class="grid-2">
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=80" alt=""></div><div class="card-body"><h3>How the BBC switched 4,200 monthly staff trips to UEY</h3><p>A 38% reduction in ground-transport spend and a 26% reduction in carbon footprint.</p></div></div>
    <div class="card"><div class="card-image"><img src="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1400&q=80" alt=""></div><div class="card-body"><h3>British Airways · Heathrow crew transport at scale</h3><p>1,200 dedicated rides every night, on time, every night.</p></div></div>
  </div>
</section>

<section class="container reveal" id="blog">
  <div class="section-eyebrow">Resources & blogs</div>
  <h2 class="section-title">From the UEY team.</h2>
  <div class="grid-3">
    <div class="card"><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">Engineering</div><h3>Why our routing engine re-plans every 4 seconds</h3><p>A short technical post on Kalman filters, GPS noise and how we keep the blue dot steady.</p></div></div>
    <div class="card"><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">Safety</div><h3>What a 12-second SOS response actually means</h3><p>The architecture, training and tooling that backs every press of the button.</p></div></div>
    <div class="card"><div class="card-body"><div style="font-size:13px; color: var(--ink-soft); margin-bottom:8px;">Riders</div><h3>How frequent flyers use UEY at UK airports</h3><p>Real patterns from real riders — and the tips that save them the most time.</p></div></div>
  </div>
</section>

@endsection
