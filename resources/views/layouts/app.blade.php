<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Jelajah Tegal — Super-app Pariwisata Kota & Kabupaten Tegal')</title>
  <meta name="description" content="@yield('meta_description', 'Temukan, rencanakan, dan jelajahi Tegal. Wisata, kuliner, penginapan, event, sewa kendaraan, dan oleh-oleh dalam satu aplikasi.')" />
  <link rel="icon" href="/favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet" />
  
  <!-- Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  
  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.01em; }
    .eyebrow { font-family: 'Inter', sans-serif; text-transform: uppercase; letter-spacing: 0.12em; font-size: 12px; font-weight: 600; }
  </style>
  @stack('head')
</head>
<body class="min-h-screen bg-surface text-on-surface antialiased">
  @yield('body')
</body>
</html>