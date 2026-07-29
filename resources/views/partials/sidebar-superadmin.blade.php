<p class="nav-section">Utama</p>
<a href="{{ url('/superadmin/dashboard') }}" class="nav-item active">📊 Ringkasan</a>
<a href="#" class="nav-item">📈 Analitik & KPI</a>
<a href="#" class="nav-item">🧾 Audit Log</a>

<p class="nav-section">Manajemen Platform</p>
<a href="#" class="nav-item">🏢 Mitra</a>
<a href="#" class="nav-item">👥 Pengguna</a>
<a href="#" class="nav-item">🛡️ Peran & Akses</a>
<a href="#" class="nav-item">🧑‍💼 Tim Internal</a>

<p class="nav-section">Konten & Katalog</p>
<a href="#" class="nav-item">🏞️ Wisata</a>
<a href="#" class="nav-item">🍜 Kuliner</a>
<a href="#" class="nav-item">🛏️ Penginapan</a>
<a href="#" class="nav-item">🎉 Event</a>
<a href="#" class="nav-item">🚗 Sewa Kendaraan</a>
<a href="#" class="nav-item">🛍️ Produk / Oleh-oleh</a>
<a href="#" class="nav-item">📌 Template Rute</a>
<a href="#" class="nav-item">🗺️ Peta Jalur Guci</a>

<p class="nav-section">Operasional</p>
<a href="#" class="nav-item">💳 Transaksi</a>
<a href="#" class="nav-item">💰 Komisi & Biaya</a>
<a href="#" class="nav-item">🏦 Klaim Penarikan</a>
<a href="#" class="nav-item">🎫 Voucher</a>
<a href="#" class="nav-item">🛡️ Moderasi Ulasan</a>

<p class="nav-section">Sistem</p>
<a href="#" class="nav-item">🏠 CMS Beranda</a>
<a href="#" class="nav-item">📢 Broadcast</a>
<a href="#" class="nav-item">⚙️ Master Data</a>
<a href="#" class="nav-item">🔧 Pengaturan</a>
*** Add File: resources/views/partials/sidebar-admin.blade.php
<p class="nav-section">Utama</p>
<a href="{{ url('/admin/dashboard') }}" class="nav-item active">📊 Ringkasan</a>
<a href="#" class="nav-item">📈 Analitik</a>

<p class="nav-section">Konten & Moderasi</p>
<a href="#" class="nav-item">🏞️ Wisata</a>
<a href="#" class="nav-item">🍜 Kuliner</a>
<a href="#" class="nav-item">🛏️ Penginapan</a>
<a href="#" class="nav-item">🎉 Event</a>
<a href="#" class="nav-item">🚗 Sewa Kendaraan</a>
<a href="#" class="nav-item">🛍️ Produk</a>
<a href="#" class="nav-item">📌 Template Rute</a>
<a href="#" class="nav-item">🗺️ Update Jalur Guci</a>
<a href="#" class="nav-item">🛡️ Moderasi Ulasan</a>

<p class="nav-section">Operasi Lapangan</p>
<a href="#" class="nav-item">🚦 Status Lalu Lintas</a>
<a href="#" class="nav-item">🌤️ Cuaca & Suhu</a>
<a href="#" class="nav-item">🅿️ Okupansi Parkir</a>
<a href="#" class="nav-item">🚨 Pengumuman Darurat</a>

<p class="nav-section">Layanan Mitra</p>
<a href="#" class="nav-item">🏢 Mitra</a>
<a href="#" class="nav-item">🏦 Klaim Penarikan</a>
<a href="#" class="nav-item">🎫 Voucher</a>
*** Add File: resources/views/partials/sidebar-mitra.blade.php
<p class="nav-section">Utama</p>
<a href="{{ url('/mitra/dashboard') }}" class="nav-item active">📊 Ringkasan</a>
<a href="#" class="nav-item">📈 Statistik Toko</a>

<p class="nav-section">Katalog Saya</p>
<a href="#" class="nav-item">🏞️ Listing Wisata</a>
<a href="#" class="nav-item">🍜 Menu Kuliner</a>
<a href="#" class="nav-item">🛏️ Kamar / Properti</a>
<a href="#" class="nav-item">🎉 Event</a>
<a href="#" class="nav-item">🚗 Unit Kendaraan</a>
<a href="#" class="nav-item">🛍️ Produk Oleh-oleh</a>

<p class="nav-section">Pesanan</p>
<a href="#" class="nav-item">🛎️ Pesanan Masuk</a>
<a href="#" class="nav-item" style="color:#fc8f34">⚡ Mode Transit</a>
<a href="#" class="nav-item">📅 Reservasi & Kalender</a>
<a href="#" class="nav-item">✅ Riwayat Pesanan</a>

<p class="nav-section">Keuangan</p>
<a href="#" class="nav-item">💰 Saldo & Mutasi</a>
<a href="#" class="nav-item">🏦 Klaim Penarikan</a>
<a href="#" class="nav-item">🧾 Rekening Bank</a>

<p class="nav-section">Akun</p>
<a href="#" class="nav-item">🏢 Profil Bisnis</a>
<a href="#" class="nav-item">👥 Sub-akun Staff</a>
<a href="#" class="nav-item">⭐ Ulasan Pelanggan</a>
<a href="#" class="nav-item">🔔 Notifikasi</a>
*** Add File: resources/views/superadmin/dashboard.blade.php
@extends('layouts.dashboard')
@section('title', 'Superadmin')
@section('role_label', 'Superadmin')
@section('breadcrumb', 'Superadmin · Ringkasan')
@section('page_title', 'Selamat pagi, Admin 👋')
@section('page_subtitle', 'Kondisi platform Jelajah Tegal hari ini.')
@section('sidebar')@include('partials.sidebar-superadmin')@endsection
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([
    ['GMV Hari Ini','Rp 128,4 jt','+12,4%','primary'],
    ['Transaksi','1.284','+8,1%','tertiary'],
    ['Mitra Aktif','462','+3','secondary'],
    ['Klaim Menunggu','23','Rp 84,2 jt','danger'],
  ] as $row)
    <div class="rounded-lg bg-white p-5 shadow-card">
      <p class="text-xs uppercase tracking-widest text-on-surface-variant font-semibold">{{ $row[0] }}</p>
      <p class="mt-2 font-display font-extrabold text-2xl">{{ $row[1] }}</p>
      <p class="mt-1 text-xs font-semibold text-{{ $row[3] }}">{{ $row[2] }}</p>
    </div>
  @endforeach
</div>

<div class="mt-6 grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 rounded-lg bg-white p-6 shadow-card">
    <div class="flex items-center justify-between">
      <h3 class="font-display font-bold">Transaksi 14 Hari</h3>
      <select class="text-xs rounded-md border border-outline-variant px-2 py-1"><option>Semua Modul</option><option>Wisata</option><option>Kuliner</option></select>
    </div>
    <div class="mt-6 h-56 flex items-end gap-2">
      @for($i=0;$i<14;$i++)
        <div class="flex-1 bg-primary/80 rounded-t hover:bg-primary" style="height: {{ rand(30,100) }}%"></div>
      @endfor
    </div>
  </div>
  <div class="rounded-lg bg-white p-6 shadow-card">
    <h3 class="font-display font-bold">Status Jalur Guci</h3>
    <ul class="mt-4 space-y-3 text-sm">
      <li class="flex items-center justify-between"><span>Lalu Lintas</span><span class="rounded-full bg-traffic-clear/10 text-traffic-clear px-2.5 py-0.5 text-xs font-semibold">Lancar</span></li>
      <li class="flex items-center justify-between"><span>Cuaca</span><span class="rounded-full bg-tertiary/10 text-tertiary px-2.5 py-0.5 text-xs font-semibold">24°C Cerah</span></li>
      <li class="flex items-center justify-between"><span>Parkir</span><span class="rounded-full bg-traffic-moderate/10 text-traffic-moderate px-2.5 py-0.5 text-xs font-semibold">42%</span></li>
      <li class="flex items-center justify-between"><span>Villa</span><span class="rounded-full bg-primary/10 text-primary px-2.5 py-0.5 text-xs font-semibold">61% tersedia</span></li>
    </ul>
    <button class="mt-5 w-full rounded-md bg-primary text-white font-semibold py-2 text-sm">Perbarui Status</button>
  </div>
</div>

<div class="mt-6 grid lg:grid-cols-2 gap-6">
  <div class="rounded-lg bg-white p-6 shadow-card">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-display font-bold">Klaim Menunggu Verifikasi</h3>
      <a href="#" class="text-sm text-primary font-semibold">Lihat semua</a>
    </div>
    <table class="w-full text-sm">
      <thead class="text-left text-xs uppercase text-on-surface-variant"><tr><th class="py-2">Mitra</th><th>Nominal</th><th>Tanggal</th><th></th></tr></thead>
      <tbody class="divide-y divide-outline-variant/50">
        @foreach([['Warung Sate Balibul','Rp 4.250.000','27 Jul'],['Villa Guci Sejuk','Rp 12.800.000','27 Jul'],['Rental Motor Slawi','Rp 1.600.000','26 Jul']] as $r)
          <tr><td class="py-3 font-semibold">{{ $r[0] }}</td><td class="font-mono">{{ $r[1] }}</td><td class="text-on-surface-variant">{{ $r[2] }}</td><td class="text-right"><button class="rounded-md bg-primary text-white px-3 py-1 text-xs font-semibold">Proses</button></td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="rounded-lg bg-white p-6 shadow-card">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-display font-bold">Moderasi Ulasan</h3>
      <a href="#" class="text-sm text-primary font-semibold">Antrian: 12</a>
    </div>
    <ul class="space-y-3">
      @foreach(['Pantai Alam Indah','Sate Kambing Balibul','Villa Guci Sejuk'] as $r)
        <li class="rounded-md border border-outline-variant/60 p-3">
          <div class="flex items-center justify-between"><span class="font-semibold text-sm">{{ $r }}</span><span class="text-xs text-on-surface-variant">2j lalu</span></div>
          <p class="mt-1 text-sm text-on-surface-variant">Ulasan dilaporkan oleh pengguna: konten mencurigakan / spam.</p>
          <div class="mt-2 flex gap-2"><button class="rounded-md bg-primary text-white px-3 py-1 text-xs font-semibold">Setujui</button><button class="rounded-md bg-danger text-white px-3 py-1 text-xs font-semibold">Takedown</button></div>
        </li>
      @endforeach
    </ul>
  </div>
</div>
@endsection