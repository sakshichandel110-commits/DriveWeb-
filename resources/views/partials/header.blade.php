@php
  $megas = [
    'Rides' => [
      'route' => 'rides',
      'links' => [
        ['Our service', route('rides')],
        ['Where we operate', route('rides').'#coverage'],
        ['How it works', route('rides').'#how'],
        ['Pricing', route('rides').'#pricing'],
        ['Download app', route('rides').'#app'],
      ],
      'image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=1600&q=80',
      'alt'   => 'Premium UEY vehicle with chauffeur',
    ],
    'Technology' => [
      'route' => 'technology',
      'links' => [
        ['AI routing', route('technology').'#ai'],
        ['Smart dispatch', route('technology').'#dispatch'],
        ['Real-time tracking', route('technology').'#tracking'],
        ['Fleet intelligence', route('technology').'#fleet'],
        ['Mobile app technology', route('technology').'#app-tech'],
      ],
      'image' => 'https://images.unsplash.com/photo-1581090464777-f3220bbe1b8b?auto=format&fit=crop&w=1600&q=80',
      'alt'   => 'UEY technology platform',
    ],
    'Safety' => [
      'route' => 'safety',
      'links' => [
        ['Safety standards', route('safety').'#standards'],
        ['Driver verification', route('safety').'#drivers'],
        ['Emergency support', route('safety').'#emergency'],
        ['Vehicle monitoring', route('safety').'#monitoring'],
        ['Safety reports', route('safety').'#reports'],
      ],
      'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80',
      'alt'   => 'UEY vehicle on safe city road',
    ],
    'About' => [
      'route' => 'about',
      'links' => [
        ['Our story', route('about').'#story'],
        ['Mission', route('about').'#mission'],
        ['Vision', route('about').'#vision'],
        ['Partners', route('about').'#partners'],
        ['Leadership', route('about').'#leadership'],
      ],
      'image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1600&q=80',
      'alt'   => 'UEY leadership team',
    ],
    'Community' => [
      'route' => 'community',
      'links' => [
        ['News', route('community').'#news'],
        ['Events', route('community').'#events'],
        ['Case studies', route('community').'#cases'],
        ['Resources', route('community').'#resources'],
        ['Blogs', route('community').'#blog'],
      ],
      'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1600&q=80',
      'alt'   => 'UEY community in the UK',
    ],
  ];
@endphp

<header class="site-header">
  <div class="header-inner">
    <a href="{{ route('home') }}" class="brand">U<span>E</span>Y</a>

    <nav class="nav">
      @foreach($megas as $label => $m)
        <div class="nav-item has-mega">
          <a href="{{ route($m['route']) }}" class="nav-link">{{ $label }}</a>
          <div class="mega">
            <div>
              <div class="mega-title">{{ $label === 'About' ? 'About UEY' : $label }}</div>
            </div>
            <div class="mega-links">
              @foreach($m['links'] as $l)
                <a href="{{ $l[1] }}">{{ $l[0] }}</a>
              @endforeach
            </div>
            <div class="mega-image">
              <img src="{{ $m['image'] }}" alt="{{ $m['alt'] }}" loading="lazy">
            </div>
          </div>
        </div>
      @endforeach
      <div class="nav-item">
        <a href="{{ route('contact') }}" class="nav-link">Contact</a>
      </div>
    </nav>

    <div class="header-actions">
      <button class="icon-btn icon-search" aria-label="Search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      </button>
      <a href="#download" class="btn btn-primary">Download App</a>
      <button class="mobile-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span class="hamburger">
          <span></span>
          <span></span>
          <span></span>
        </span>
      </button>
    </div>
  </div>

</header>

{{-- Mobile slide-in nav (outside <header> to escape sticky stacking context) --}}
<div class="mobile-nav" id="mobileNav" aria-hidden="true">

  {{-- Mega menu items with accordion --}}
  @foreach($megas as $label => $m)
    <div class="mobile-nav-item">
      <button class="mobile-nav-toggle" aria-expanded="false">
        {{ $label }}
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
      </button>
      <div class="mobile-sub">
        @foreach($m['links'] as $l)
          <a href="{{ $l[1] }}">{{ $l[0] }}</a>
        @endforeach
      </div>
    </div>
  @endforeach

  {{-- Contact (no sub-menu) --}}
  <div class="mobile-nav-item">
    <div class="mobile-nav-top">
      <a href="{{ route('contact') }}">Contact</a>
    </div>
  </div>

  {{-- Download CTA --}}
  <div class="mobile-nav-footer">
    <a href="#download" class="btn">Download App</a>
  </div>

</div>
