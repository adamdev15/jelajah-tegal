@extends('layouts.dashboard')
@section('title', 'Mitra')
@section('role_label', 'Mitra')
@section('breadcrumb', 'Mitra · Ringkasan')
@section('page_title', 'Halo, Warung Sate Balibul 👋')
@section('page_subtitle', 'Pesanan Mode Transit dan performa toko hari ini.')
@section('sidebar')@include('partials.sidebar-mitra')@endsection
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([
    ['Saldo Tersedia','Rp 8.420.000','+Rp 620rb hari ini','primary'],
    ['Pesanan Hari Ini','34','12 Transit','secondary'],
    ['Rating','4,8','128 ulasan','warning'],
    ['Klaim Diproses','Rp 4.250.000','Menunggu verifikasi','tertiary'],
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
      <div><h3 class="font-display font-bold">⚡ Mode Transit — Pesanan Masuk</h3><p class="text-xs text-on-surface-variant mt-0.5">Konfirmasi &lt; 60 detik untuk hindari penalti.</p></div>
      <label class="inline-flex items-center gap-2 text-sm font-semibold"><span>Aktif</span><span class="relative inline-block w-10 h-6 rounded-full bg-primary"><span class="absolute top-0.5 right-0.5 w-5 h-5 bg-white rounded-full"></span></span></label>
    </div>
    <ul class="mt-5 space-y-3">
      @foreach([['#TR-8291','Budi S.','2 Sate Kambing + Teh Poci','Rp 96.000','00:47'],['#TR-8290','Rina P.','1 Nasi Lengko + Es Teh','Rp 42.000','01:12']] as $o)
        <li class="rounded-md border border-secondary-hover/50 bg-secondary-hover/5 p-4">
          <div class="flex items-center justify-between">
            <div><p class="font-semibold">{{ $o[0] }} · {{ $o[1] }}</p><p class="text-sm text-on-surface-variant">{{ $o[2] }}</p></div>
            <div class="text-right"><p class="font-mono font-semibold">{{ $o[3] }}</p><p class="text-xs text-secondary font-bold">⏱ Est. {{ $o[4] }}</p></div>
          </div>
          <div class="mt-3 flex flex-wrap gap-2">
            <button class="rounded-md bg-secondary-hover hover:bg-secondary text-white font-semibold px-4 py-2 text-sm">✅ Terima & Siapkan</button>
            <button class="rounded-md bg-white border border-outline-variant font-semibold px-4 py-2 text-sm">Tolak</button>
            <button class="ml-auto rounded-md bg-primary text-white font-semibold px-4 py-2 text-sm">Siap Diambil 📦</button>
          </div>
        </li>
      @endforeach
    </ul>
  </div>

  <div class="rounded-lg bg-white p-6 shadow-card">
    <h3 class="font-display font-bold">Saldo & Klaim</h3>
    <div class="mt-4 rounded-md bg-primary text-white p-4">
      <p class="text-xs uppercase tracking-widest text-primary-container">Saldo Tersedia</p>
      <p class="mt-1 font-display font-extrabold text-3xl">Rp 8.420.000</p>
      <button class="mt-3 w-full rounded-md bg-white text-primary font-semibold py-2 text-sm">Ajukan Klaim Penarikan</button>
    </div>
    <h4 class="mt-6 text-sm font-bold">Klaim Terakhir</h4>
    <ul class="mt-3 space-y-2 text-sm">
      @foreach([['#CLM-241','Rp 4.250.000','Menunggu','warning'],['#CLM-238','Rp 3.100.000','Selesai','success'],['#CLM-232','Rp 2.700.000','Selesai','success']] as $c)
        <li class="flex items-center justify-between border-b border-outline-variant/50 pb-2">
          <div><p class="font-mono text-xs">{{ $c[0] }}</p><p class="font-semibold">{{ $c[1] }}</p></div>
          <span class="rounded-full bg-{{ $c[3] }}/15 text-{{ $c[3] }} px-2.5 py-0.5 text-xs font-semibold">{{ $c[2] }}</span>
        </li>
      @endforeach
    </ul>
  </div>
</div>

<div class="mt-6 grid lg:grid-cols-2 gap-6">
  <div class="rounded-lg bg-white p-6 shadow-card">
    <div class="flex items-center justify-between mb-4"><h3 class="font-display font-bold">Reservasi Mendatang</h3><a href="#" class="text-sm text-primary font-semibold">Kelola kalender</a></div>
    <ul class="space-y-3 text-sm">
      @foreach([['Meja 4 (6 pax)','28 Jul · 19:00','Farrel'],['Meja 2 (2 pax)','28 Jul · 20:30','Sari'],['Meja Outdoor (4 pax)','29 Jul · 18:00','Andi']] as $r)
        <li class="flex items-center justify-between"><div><p class="font-semibold">{{ $r[0] }}</p><p class="text-on-surface-variant text-xs">{{ $r[1] }} · {{ $r[2] }}</p></div><button class="rounded-md bg-primary/10 text-primary font-semibold px-3 py-1 text-xs">Detail</button></li>
      @endforeach
    </ul>
  </div>
  <div class="rounded-lg bg-white p-6 shadow-card">
    <div class="flex items-center justify-between mb-4"><h3 class="font-display font-bold">Ulasan Terbaru</h3><a href="#" class="text-sm text-primary font-semibold">Semua ulasan</a></div>
    <ul class="space-y-3 text-sm">
      @foreach([['Rina P.','★★★★★','Sate empuk, pelayanan cepat!'],['Budi S.','★★★★☆','Enak, tapi antrian panjang saat weekend.'],['Sari','★★★★★','Recommended untuk mampir jalur Pantura.']] as $u)
        <li class="border-b border-outline-variant/50 pb-2">
          <div class="flex justify-between"><span class="font-semibold">{{ $u[0] }}</span><span class="text-secondary-hover">{{ $u[1] }}</span></div>
          <p class="text-on-surface-variant">{{ $u[2] }}</p>
        </li>
      @endforeach
    </ul>
  </div>
</div>
@endsection