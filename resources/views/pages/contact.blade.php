@extends('layouts.app')
@section('title', 'Contact — UEY')
@section('description', 'Get in touch with UEY. Offices in London, Manchester and Edinburgh. 24/7 rider support.')

@section('content')

<section class="page-header">
  <div class="container">
    <div class="page-eyebrow">Contact</div>
    <h1>Let's talk.</h1>
    <p class="page-lead">Whether you're a rider, a future driver, or a business looking to partner — we'd love to hear from you.</p>
  </div>
</section>

<section class="container reveal">
  <div class="contact-grid">
    <div class="contact-info">
      <div class="section-eyebrow">Head office</div>
      <h2 class="section-title" style="font-size: clamp(28px,3vw,40px);">UEY Mobility Ltd.</h2>
      <p style="margin-top: 24px;">12 Hanover Square<br>London W1S 1JJ<br>United Kingdom</p>

      <strong>Phone</strong>
      <p>+44 (0)20 7946 0123</p>

      <strong>Email</strong>
      <p>hello@uey.co.uk · partners@uey.co.uk · press@uey.co.uk</p>

      <strong>Business hours</strong>
      <p>Office: Mon–Fri 09:00–18:00 GMT<br>Rider support: 24 / 7 / 365</p>

      <strong>Other offices</strong>
      <p>Manchester · Edinburgh · Birmingham · Cardiff · Belfast</p>

      <div style="margin-top: 32px; border-radius: 12px; overflow: hidden; aspect-ratio: 16/9;">
        <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=-0.15%2C51.50%2C-0.13%2C51.52&layer=mapnik" style="width:100%; height:100%; border:0;" loading="lazy"></iframe>
      </div>
    </div>

    <div>
      <div class="section-eyebrow">Send a message</div>
      <h2 class="section-title" style="font-size: clamp(28px,3vw,40px); margin-bottom: 32px;">We reply within one business day.</h2>

      @if(session('status'))
        <div class="alert">{{ session('status') }}</div>
      @endif

      <form method="POST" action="{{ route('contact.submit') }}">
        @csrf
        <div class="form-field">
          <label for="name">Your name</label>
          <input type="text" id="name" name="name" required value="{{ old('name') }}">
        </div>
        <div class="form-field">
          <label for="email">Email address</label>
          <input type="email" id="email" name="email" required value="{{ old('email') }}">
        </div>
        <div class="form-field">
          <label for="subject">Subject</label>
          <input type="text" id="subject" name="subject" required value="{{ old('subject') }}">
        </div>
        <div class="form-field">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send message</button>
      </form>
    </div>
  </div>
</section>

@endsection
