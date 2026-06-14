<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title', 'UEY — The Premium Mobility Service')</title>
<meta name="description" content="@yield('description', 'UEY — premium car driving and mobility service across the United Kingdom.')" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v=2">
</head>
<body>
@include('partials.header')

<main>
  @yield('content')
</main>

@include('partials.footer')

<script src="{{ asset('assets/js/app.js') }}?v=2"></script>
@stack('scripts')
</body>
</html>
