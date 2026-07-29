<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Dashboard') — Jelajah Tegal</title>
  <link rel="icon" href="/favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet" />
  
  <!-- Icons & Alpine -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
  
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.01em; }
    
    /* Navigation Styles */
    .nav-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0.875rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        color: #94a3b8; /* slate-400 */
        transition: all 0.2s;
        position: relative;
    }
    .nav-item:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }
    .nav-item.active {
        background: #059669; /* emerald-600 */
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
    }
    .nav-section {
        text-transform: uppercase;
        letter-spacing: 0.12em;
        font-size: 0.7rem;
        color: #34d399; /* emerald-400 */
        padding: 1rem 0.875rem 0.5rem;
        font-weight: 600;
        white-space: nowrap;
    }
    
    /* Tooltip when collapsed */
    .nav-item .tooltip {
        position: absolute;
        left: 100%;
        margin-left: 0.5rem;
        padding: 0.375rem 0.75rem;
        background: #1e293b; /* slate-800 */
        color: #ffffff;
        font-size: 0.75rem;
        border-radius: 0.375rem;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s;
        z-index: 50;
    }
    .sidebar-collapsed .nav-item:hover .tooltip {
        opacity: 1;
    }
  </style>
</head>
<body class="bg-surface-container text-on-surface antialiased" x-data="{ sidebarOpen: true, mobileOpen: false }">
  <div class="min-h-screen flex w-full overflow-hidden">
    
    <!-- Mobile Overlay -->
    <div x-show="mobileOpen" class="fixed inset-0 z-40 bg-on-surface/50 backdrop-blur-sm lg:hidden" @click="mobileOpen = false" x-transition.opacity></div>

    <!-- Sidebar -->
    <aside 
      :class="{ 
          'w-[280px]': sidebarOpen, 
          'w-[80px] sidebar-collapsed': !sidebarOpen,
          'translate-x-0': mobileOpen,
          '-translate-x-full': !mobileOpen
      }"
      class="fixed inset-y-0 left-0 z-50 flex flex-col bg-slate-900 text-white transition-all duration-300 ease-in-out lg:relative lg:translate-x-0 flex-shrink-0"
    >
      <!-- Sidebar Header -->
      <div class="h-16 px-5 flex items-center border-b border-white/10" :class="sidebarOpen ? 'gap-3' : 'justify-center'">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-9 h-9 object-contain flex-shrink-0" />
        <div x-show="sidebarOpen" x-transition.opacity class="min-w-0 overflow-hidden">
          <p class="font-display font-extrabold leading-tight truncate">Jelajah Tegal</p>
          <p class="text-xs text-primary-container/80 truncate">@yield('role_label', 'Dashboard')</p>
        </div>
        <!-- Close Mobile button -->
        <button class="lg:hidden ml-auto text-white/70 hover:text-white" @click="mobileOpen = false" x-show="sidebarOpen">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 overflow-x-hidden scrollbar-hide">
        @include('layouts.navigation')
      </nav>

      <!-- Sidebar Footer -->
      <div class="p-4 border-t border-white/10 flex items-center" :class="sidebarOpen ? 'gap-3' : 'justify-center'">
        <div class="w-9 h-9 rounded-full bg-secondary grid place-items-center font-bold flex-shrink-0">{{ strtoupper(substr(Auth::user()->name ?? 'JT',0,1)) }}</div>
        <div x-show="sidebarOpen" x-transition.opacity class="flex-1 min-w-0">
          <p class="text-sm font-semibold truncate">{{ Auth::user()->name ?? 'Pengguna' }}</p>
          <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email ?? 'user@tegal.id' }}</p>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 w-full transition-all duration-300 ease-in-out">
      <!-- Navbar -->
      <header class="sticky top-0 z-30 bg-white border-b border-outline-variant/60">
        <div class="h-16 px-5 lg:px-8 flex items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <!-- Desktop Hamburger -->
            <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex items-center justify-center w-9 h-9 rounded-md text-on-surface-variant hover:bg-surface-container">
              <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <!-- Mobile Hamburger -->
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden flex items-center justify-center w-9 h-9 rounded-md text-on-surface-variant hover:bg-surface-container">
              <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            
            <div class="hidden sm:block flex-1 max-w-md">
              <div class="relative">
                  <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-outline"></i>
                  <input type="search" placeholder="Cari sesuatu..." class="w-full pl-9 pr-4 py-2 bg-surface-container border-transparent rounded-lg text-sm focus:border-primary focus:ring focus:ring-primary/20 transition-all" />
              </div>
            </div>
          </div>

          <div class="flex items-center gap-2 sm:gap-4">
            <!-- Notifications -->
            <button class="relative p-2 text-on-surface-variant hover:bg-surface-container rounded-full transition-colors">
              <i data-lucide="bell" class="w-5 h-5"></i>
              <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-danger border border-white"></span>
            </button>
            <!-- Messages -->
            <button class="hidden sm:flex relative p-2 text-on-surface-variant hover:bg-surface-container rounded-full transition-colors">
              <i data-lucide="message-square" class="w-5 h-5"></i>
            </button>
            
            <!-- User Dropdown (Alpine) -->
            <div class="relative ml-2 border-l border-outline-variant pl-4" x-data="{ userMenu: false }">
              <button @click="userMenu = !userMenu" @click.away="userMenu = false" class="flex items-center gap-2 text-left focus:outline-none">
                <div class="w-8 h-8 rounded-full bg-primary-container text-primary font-bold grid place-items-center text-sm">
                    {{ strtoupper(substr(Auth::user()->name ?? 'JT',0,1)) }}
                </div>
                <div class="hidden md:block leading-tight">
                    <p class="text-sm font-semibold text-on-surface">{{ Auth::user()->name ?? 'Pengguna' }}</p>
                    <p class="text-xs text-on-surface-variant">@yield('role_label','Dashboard')</p>
                </div>
                <i data-lucide="chevron-down" class="hidden md:block w-4 h-4 text-outline"></i>
              </button>

              <!-- Dropdown Menu -->
              <div x-show="userMenu" x-transition.opacity class="absolute right-0 mt-3 w-48 bg-white rounded-lg shadow-float border border-outline-variant/30 py-1 z-50">
                  <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-on-surface hover:bg-surface-container">
                      <i data-lucide="user-circle" class="w-4 h-4 text-on-surface-variant"></i> Profil
                  </a>
                  <a href="#" class="flex items-center gap-2 px-4 py-2 text-sm text-on-surface hover:bg-surface-container">
                      <i data-lucide="settings" class="w-4 h-4 text-on-surface-variant"></i> Pengaturan
                  </a>
                  <hr class="my-1 border-outline-variant/30">
                  <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-danger hover:bg-danger/10 text-left">
                          <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                      </button>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Scrollable Area -->
      <main class="flex-1 overflow-y-auto p-5 lg:p-8">
        @yield('breadcrumb')
        <div class="mb-6">
          <h1 class="font-display font-extrabold text-2xl md:text-3xl text-on-surface tracking-tight">@yield('page_title', 'Ringkasan')</h1>
          @hasSection('page_subtitle')
            <p class="mt-1 text-on-surface-variant">@yield('page_subtitle')</p>
          @endif
        </div>
        
        @yield('content')
      </main>
    </div>
  </div>

  <script>
    // Initialize Lucide icons
    lucide.createIcons();
    
    // Optional: Re-init icons when Alpine makes DOM changes
    document.addEventListener('alpine:initialized', () => {
        lucide.createIcons();
    });
  </script>
</body>
</html>