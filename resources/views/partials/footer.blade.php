<footer>
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="brand" style="color:#fff; margin-bottom: 20px;">U<span>E</span>Y</div>
        <p style="max-width: 32ch;">The premium mobility service connecting every corner of the United Kingdom — at the touch of a button.</p>
      </div>
      <div>
        <h4>Rides</h4>
        <a href="{{ route('rides') }}">Our service</a>
        <a href="{{ route('rides') }}#how">How it works</a>
        <a href="{{ route('rides') }}#pricing">Pricing</a>
        <a href="{{ route('rides') }}#coverage">Where we operate</a>
      </div>
      <div>
        <h4>Company</h4>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('community') }}">Community</a>
        <a href="{{ route('contact') }}">Contact</a>
        <a href="{{ route('safety') }}">Safety</a>
      </div>
      <div>
        <h4>Tech</h4>
        <a href="{{ route('technology') }}">AI routing</a>
        <a href="{{ route('technology') }}#dispatch">Smart dispatch</a>
        <a href="{{ route('technology') }}#tracking">Real-time tracking</a>
        <a href="{{ route('technology') }}#fleet">Fleet intelligence</a>
      </div>
      <div>
        <h4>Get the app</h4>
        <a href="#">Download on iOS</a>
        <a href="#">Get it on Android</a>
        <a href="#">Driver portal</a>
        <a href="#">Press</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} UEY Mobility Ltd. Registered in the United Kingdom.</span>
      <span>Privacy · Terms · Cookies</span>
    </div>
  </div>
</footer>
