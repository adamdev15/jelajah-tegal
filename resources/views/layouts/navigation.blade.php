@php
$user = Auth::user();
$isAdmin = \App\Models\AdminUser::where('auth_id', $user->id ?? 0)->first();
$isMitra = \App\Models\MitraUser::where('user_id', $user->id ?? 0)->first();

$activeRole = $role ?? 'konsumen';
if (!isset($role)) {
    if ($isAdmin && $isAdmin->role === 'superadmin') $activeRole = 'superadmin';
    elseif ($isAdmin) $activeRole = 'admin';
    elseif ($isMitra) $activeRole = 'mitra';
}
@endphp

<div class="flex-1 space-y-1">
@if($activeRole === 'superadmin')
    <p x-show="sidebarOpen" class="nav-section">MENU</p>
    <p x-show="!sidebarOpen" class="nav-section text-center">···</p>
    
    <a href="{{ route('superadmin.dashboard') ?? '#' }}" class="nav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate flex-1">Dashboard</span>
        <span x-show="sidebarOpen && {{ request()->routeIs('superadmin.dashboard') ? 'true' : 'false' }}" class="text-[10px] font-bold bg-white text-emerald-700 px-1.5 py-0.5 rounded border border-emerald-100">12+</span>
        <span class="tooltip">Dashboard</span>
    </a>

    <p x-show="sidebarOpen" class="nav-section">CATALOG</p>
    <p x-show="!sidebarOpen" class="nav-section text-center">···</p>

    <a href="#" class="nav-item">
        <i data-lucide="map-pinned" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Wisata</span>
        <span class="tooltip">Wisata</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="utensils-crossed" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Kuliner</span>
        <span class="tooltip">Kuliner</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="hotel" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Hotel</span>
        <span class="tooltip">Hotel</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="calendar-days" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Event</span>
        <span class="tooltip">Event</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="store" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">UMKM</span>
        <span class="tooltip">UMKM</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="briefcase-business" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Paket Wisata</span>
        <span class="tooltip">Paket Wisata</span>
    </a>

    <p x-show="sidebarOpen" class="nav-section">SERVICES</p>
    <p x-show="!sidebarOpen" class="nav-section text-center">···</p>

    <a href="#" class="nav-item">
        <i data-lucide="car-front" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Rental Mobil</span>
        <span class="tooltip">Rental Mobil</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="bike" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Rental Motor</span>
        <span class="tooltip">Rental Motor</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="badge-info" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Tour Guide</span>
        <span class="tooltip">Tour Guide</span>
    </a>

    <p x-show="sidebarOpen" class="nav-section">TRANSACTIONS</p>
    <p x-show="!sidebarOpen" class="nav-section text-center">···</p>

    <a href="#" class="nav-item">
        <i data-lucide="message-circle-star" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Review</span>
        <span class="tooltip">Review</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="ticket" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Tiket</span>
        <span class="tooltip">Tiket</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="badge-percent" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Promo</span>
        <span class="tooltip">Promo</span>
    </a>

    <p x-show="sidebarOpen" class="nav-section">GENERAL</p>
    <p x-show="!sidebarOpen" class="nav-section text-center">···</p>

    <a href="#" class="nav-item">
        <i data-lucide="users" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Pengguna</span>
        <span class="tooltip">Pengguna</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="shield-check" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Role</span>
        <span class="tooltip">Role</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="settings" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Pengaturan</span>
        <span class="tooltip">Pengaturan</span>
    </a>

@elseif($activeRole === 'mitra')
    <p x-show="sidebarOpen" class="nav-section">MENU</p>
    <a href="{{ route('mitra.dashboard') ?? '#' }}" class="nav-item {{ request()->routeIs('mitra.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate flex-1">Dashboard</span>
        <span class="tooltip">Dashboard</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="store" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Katalog Saya</span>
        <span class="tooltip">Katalog Saya</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="ticket" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Pesanan & Tiket</span>
        <span class="tooltip">Pesanan & Tiket</span>
    </a>
@else
    <p x-show="sidebarOpen" class="nav-section">MENU</p>
    <a href="{{ route('konsumen.dashboard') ?? '#' }}" class="nav-item {{ request()->routeIs('konsumen.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate flex-1">Dashboard Saya</span>
        <span class="tooltip">Dashboard</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="map-pinned" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">AI Trip Planner</span>
        <span class="tooltip">Trip Planner</span>
    </a>
@endif
</div>

<!-- Download App Promo Card -->
<div x-show="sidebarOpen" x-transition.opacity class="mt-8 mb-4 mx-2">
    <div class="relative overflow-hidden rounded-[20px] bg-gradient-to-br from-[#0c1b14] to-[#042f1f] text-white p-5 shadow-lg">
        <!-- Abstract Decoration -->
        <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-emerald-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute -left-8 -top-8 w-24 h-24 bg-emerald-400 rounded-full blur-2xl opacity-10"></div>
        
        <div class="relative z-10">
            <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center backdrop-blur-sm border border-white/10 mb-3">
                <i data-lucide="smartphone" class="w-5 h-5 text-emerald-400"></i>
            </div>
            <h4 class="font-display font-bold text-base mb-1">Download our Mobile App</h4>
            <p class="text-xs text-white/60 mb-4">Get easy in another way</p>
            <a href="#" class="block w-full py-2.5 bg-[#059669] hover:bg-[#047857] text-center text-sm font-bold rounded-xl transition-colors shadow-sm">
                Download
            </a>
        </div>
    </div>
</div>
