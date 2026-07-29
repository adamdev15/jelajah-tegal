<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Jelajah Tegal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet" />
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
      body { font-family: 'Inter', sans-serif; }
      h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="font-body text-on-surface antialiased bg-surface">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
        
        <!-- Background Elements -->
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary-container rounded-full blur-[100px] opacity-70 -translate-y-1/2 translate-x-1/4"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-[#ffe3d4] rounded-full blur-[80px] opacity-60 translate-y-1/3 -translate-x-1/4"></div>
        </div>

        <div>
            <a href="/" class="flex flex-col items-center gap-2">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-primary-hover flex items-center justify-center text-white font-display font-bold text-2xl shadow-float">JT</div>
                <span class="font-display font-extrabold text-2xl tracking-tight text-on-surface">Jelajah Tegal</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-8 px-8 py-8 bg-white/70 backdrop-blur-xl shadow-card border border-white/50 overflow-hidden sm:rounded-2xl">
            {{ $slot }}
        </div>
        
        <p class="mt-8 text-sm font-label text-on-surface-variant">&copy; 2026 Jelajah Tegal</p>
    </div>
</body>
</html>
