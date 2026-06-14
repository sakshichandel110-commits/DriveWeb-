# UEY — The Premium Mobility Service

A complete Laravel 12 + Vue 3 website for **UEY**, a premium car driving and mobility service across the United Kingdom. Inspired by the visual language and information architecture of Waymo.com.

---

## What's inside

- **Laravel 12** application skeleton with PSR-4 autoloading
- **Vue 3** (loaded via CDN — no `npm install` required) for the interactive UK coverage map
- **7 fully-built pages**: Home, Rides, Technology, Safety, About, Community, Contact
- **Full-width mega menus** for Rides, Technology, Safety, About, Community
- **Interactive UK SVG map** with 10 cities (London, Manchester, Birmingham, Liverpool, Leeds, Bristol, Cardiff, Edinburgh, Glasgow, Belfast)
- **Full-width hero & video bands** throughout
- **Responsive** down to 320px mobile
- **Smooth scroll-reveal animations**

## Project structure

```
uey/
├── app/
│   ├── Http/Controllers/PageController.php
│   └── Providers/AppServiceProvider.php
├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/app.php
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/app.css
│       ├── js/app.js          (header / mega menu / reveal behaviour)
│       ├── js/uk-map.js       (Vue 3 interactive UK map)
│       ├── images/            (local image folder — see Media notes)
│       └── videos/            (local video folder — see Media notes)
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── partials/header.blade.php
│   ├── partials/footer.blade.php
│   └── pages/{home,rides,technology,safety,about,community,contact}.blade.php
├── routes/
│   ├── web.php
│   └── console.php
├── storage/
├── composer.json
├── .env.example
└── artisan
```

## Quick start

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 3. Run the dev server
php artisan serve
```

Open <http://localhost:8000>.

> Requires PHP 8.2+ and Composer 2.x.

## Media notes

The site references **premium royalty-free images and videos** directly from Unsplash and Coverr CDNs, so it works out of the box with zero setup. If you want the site to be fully local/offline:

1. Download the URLs referenced in the Blade templates and `PageController.php`
2. Save images into `public/assets/images/`
3. Save videos into `public/assets/videos/`
4. Replace the remote URLs with `{{ asset('assets/images/your-file.jpg') }}`

A `.gitkeep` is included in both folders.

## Routes

| URL            | Page                                    |
| -------------- | --------------------------------------- |
| `/`            | Home (hero, why, how, UK map, app, CTA) |
| `/rides`       | Rides — service, pricing, app          |
| `/technology`  | AI routing, dispatch, tracking, fleet  |
| `/safety`      | Verification, monitoring, SOS, FAQ     |
| `/about`       | Story, mission, vision, timeline, team |
| `/community`   | News, events, case studies, blogs      |
| `/contact`     | Office info, contact form              |

## Customisation

- **Colours / typography**: edit the CSS custom properties at the top of `public/assets/css/app.css`. The accent colour is `--accent: #ff5a1f`.
- **Mega menu content**: `resources/views/partials/header.blade.php`
- **UK map cities**: `app/Http/Controllers/PageController.php` → `cities()`

## Licence

MIT. Stock media is licensed under Unsplash / Coverr free licences — check before commercial deployment.
