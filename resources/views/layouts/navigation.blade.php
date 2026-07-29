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

@if($activeRole === 'superadmin')
    <p x-show="sidebarOpen" class="nav-section">Utama</p>
    <p x-show="!sidebarOpen" class="nav-section text-center">···</p>
    
    <a href="{{ route('superadmin.dashboard') ?? '#' }}" class="nav-item {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Dashboard</span>
        <span class="tooltip">Dashboard</span>
    </a>

    <p x-show="sidebarOpen" class="nav-section">Katalog Pariwisata</p>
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

    <p x-show="sidebarOpen" class="nav-section">Transportasi & Layanan</p>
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

    <p x-show="sidebarOpen" class="nav-section">Konten & Media</p>
    <p x-show="!sidebarOpen" class="nav-section text-center">···</p>

    <a href="#" class="nav-item">
        <i data-lucide="newspaper" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Berita</span>
        <span class="tooltip">Berita</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="image" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Banner</span>
        <span class="tooltip">Banner</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="images" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Galeri</span>
        <span class="tooltip">Galeri</span>
    </a>

    <p x-show="sidebarOpen" class="nav-section">Interaksi & Transaksi</p>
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

    <p x-show="sidebarOpen" class="nav-section">Sistem</p>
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
        <i data-lucide="key-round" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Permission</span>
        <span class="tooltip">Permission</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="settings" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Pengaturan</span>
        <span class="tooltip">Pengaturan</span>
    </a>

@elseif($activeRole === 'mitra')
    <p x-show="sidebarOpen" class="nav-section">Utama</p>
    <a href="{{ route('mitra.dashboard') ?? '#' }}" class="nav-item {{ request()->routeIs('mitra.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Dashboard</span>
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
    <p x-show="sidebarOpen" class="nav-section">Utama</p>
    <a href="{{ route('konsumen.dashboard') ?? '#' }}" class="nav-item {{ request()->routeIs('konsumen.dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">Dashboard Saya</span>
        <span class="tooltip">Dashboard</span>
    </a>
    <a href="#" class="nav-item">
        <i data-lucide="map-pinned" class="w-5 h-5 flex-shrink-0"></i>
        <span x-show="sidebarOpen" class="truncate">AI Trip Planner</span>
        <span class="tooltip">Trip Planner</span>
    </a>
@endif
