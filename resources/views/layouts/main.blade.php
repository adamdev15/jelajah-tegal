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
    body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
    h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.01em; }
    
    /* Navigation Styles */
    .nav-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 0.875rem;
        color: #64748b; /* slate-500 */
        transition: all 0.2s;
        position: relative;
    }
    .nav-item:hover {
        background: #f1f5f9; /* slate-100 */
        color: #0f172a; /* slate-900 */
    }
    .nav-item.active {
        background: #ecfdf5; /* emerald-50 */
        color: #065f46; /* emerald-800 */
    }
    .nav-item.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        height: 60%;
        width: 3px;
        background-color: #059669; /* emerald-600 */
        border-radius: 0 4px 4px 0;
    }
    .nav-section {
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-size: 0.65rem;
        color: #94a3b8; /* slate-400 */
        padding: 1.5rem 1rem 0.5rem;
        font-weight: 700;
        white-space: nowrap;
    }
    
    /* Tooltip when collapsed */
    .nav-item .tooltip {
        position: absolute;
        left: 100%;
        margin-left: 0.5rem;
        padding: 0.375rem 0.75rem;
        background: #1e293b;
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
    
    /* Custom Scrollbar for Sidebar */
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
  </style>
</head>
<body class="bg-[#f8f9fa] text-slate-800 antialiased" x-data="{ sidebarOpen: true, mobileOpen: false }">
  <div class="min-h-screen flex w-full overflow-hidden">
    
    <!-- Mobile Overlay -->
    <div x-show="mobileOpen" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden" @click="mobileOpen = false" x-transition.opacity></div>

    <!-- Sidebar -->
    <aside 
      :class="{ 
          'w-[280px]': sidebarOpen, 
          'w-[80px] sidebar-collapsed': !sidebarOpen,
          'translate-x-0': mobileOpen,
          '-translate-x-full': !mobileOpen
      }"
      class="fixed inset-y-0 left-0 z-50 flex flex-col bg-white border-r border-slate-200 text-slate-600 transition-all duration-300 ease-in-out lg:relative lg:translate-x-0 flex-shrink-0"
    >
      <!-- Sidebar Header -->
      <div class="h-20 px-6 flex items-center" :class="sidebarOpen ? 'gap-3' : 'justify-center'">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain flex-shrink-0" />
        <div x-show="sidebarOpen" x-transition.opacity class="min-w-0 overflow-hidden">
          <p class="font-display font-extrabold text-xl text-slate-900 leading-tight truncate">Jelajah Tegal</p>
        </div>
        <!-- Close Mobile button -->
        <button class="lg:hidden ml-auto text-slate-400 hover:text-slate-800" @click="mobileOpen = false" x-show="sidebarOpen">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 overflow-y-auto px-4 py-2 space-y-1 overflow-x-hidden scrollbar-hide">
        @include('layouts.navigation')
      </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 w-full transition-all duration-300 ease-in-out">
      <!-- Navbar -->
      <header class="sticky top-0 z-30 bg-[#f8f9fa] pt-4 pb-2 px-5 lg:px-8">
        <div class="flex items-center justify-between gap-4 bg-white/60 backdrop-blur-md border border-white rounded-[24px] px-4 h-16 shadow-sm">
          <div class="flex items-center gap-4 flex-1">
            <!-- Desktop Hamburger -->
            <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex items-center justify-center w-9 h-9 rounded-full bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:shadow-sm transition-all shadow-sm">
              <i data-lucide="menu" class="w-4 h-4"></i>
            </button>
            <!-- Mobile Hamburger -->
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden flex items-center justify-center w-9 h-9 rounded-full bg-white border border-slate-200 text-slate-500 hover:text-slate-800 hover:shadow-sm transition-all shadow-sm">
              <i data-lucide="menu" class="w-4 h-4"></i>
            </button>
            
            <div class="hidden sm:block w-full max-w-md relative">
              <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
              <input type="search" placeholder="Search task" class="w-full pl-10 pr-12 py-2.5 bg-white border border-slate-200 rounded-full text-sm focus:border-success focus:ring-2 focus:ring-success/20 transition-all shadow-sm placeholder:text-slate-400" />
              <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center justify-center px-1.5 py-0.5 rounded border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-400">
                ⌘F
              </div>
            </div>
          </div>

          <div class="flex items-center gap-3 sm:gap-4">
            <!-- Action Icons -->
            <button class="hidden sm:flex relative items-center justify-center w-10 h-10 bg-white border border-slate-200 text-slate-600 hover:text-slate-900 rounded-full shadow-sm transition-all hover:shadow-md">
              <i data-lucide="mail" class="w-4 h-4"></i>
            </button>
            <button class="relative items-center justify-center w-10 h-10 bg-white border border-slate-200 text-slate-600 hover:text-slate-900 rounded-full shadow-sm transition-all hover:shadow-md">
              <i data-lucide="bell" class="w-4 h-4"></i>
              <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-danger border-2 border-white"></span>
            </button>
            
            <!-- User Dropdown (Alpine) -->
            <div class="relative ml-2 sm:ml-4" x-data="{ userMenu: false }">
              <button @click="userMenu = !userMenu" @click.away="userMenu = false" class="flex items-center gap-3 text-left focus:outline-none py-1 px-1 sm:pr-3 rounded-full hover:bg-slate-50 transition-colors">
                <div class="w-10 h-10 rounded-full bg-emerald-100 border-2 border-white text-emerald-700 font-bold grid place-items-center text-sm shadow-sm flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'JT',0,1)) }}
                </div>
                <div class="hidden md:block leading-tight">
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Pengguna' }}</p>
                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">{{ Auth::user()->email ?? 'user@tegal.id' }}</p>
                </div>
              </button>

              <!-- Dropdown Menu -->
              <div x-show="userMenu" x-transition.opacity class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                  <div class="px-4 py-3 border-b border-slate-100 md:hidden">
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Pengguna' }}</p>
                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">{{ Auth::user()->email ?? 'user@tegal.id' }}</p>
                  </div>
                  <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                      <i data-lucide="user-circle" class="w-4 h-4"></i> Profile
                  </a>
                  <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                      <i data-lucide="settings" class="w-4 h-4"></i> Settings
                  </a>
                  <hr class="my-1 border-slate-100">
                  <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-danger hover:bg-danger/5 transition-colors text-left">
                          <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                      </button>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Scrollable Area -->
      <main class="flex-1 overflow-y-auto px-5 lg:px-8 pb-8 pt-2">
        @yield('breadcrumb')
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
          <div>
            <h1 class="font-display font-extrabold text-3xl md:text-4xl text-slate-900 tracking-tight">@yield('page_title', 'Dashboard')</h1>
            @hasSection('page_subtitle')
              <p class="mt-2 text-sm text-slate-500 font-medium">@yield('page_subtitle')</p>
            @endif
          </div>
          @yield('page_actions')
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