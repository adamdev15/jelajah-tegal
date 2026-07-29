@extends('layouts.dashboard')
@section('title', 'Admin')
@section('role_label', 'Admin Operasional')
@section('breadcrumb', 'Admin · Ringkasan')
@section('page_title', 'Operasi Lapangan Hari Ini')
@section('page_subtitle', 'Perbarui status Jalur Guci dan moderasi konten yang masuk.')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([
    ['Update Guci Hari Ini','18','+6 jam ini','primary'],
    ['Moderasi Antrian','12','2 kritis','danger'],
    ['Listing Menunggu','7','Wisata & Kuliner','secondary'],
    ['Pengumuman Aktif','2','Cuaca ekstrem','warning'],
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
    <h3 class="font-display font-bold">Pembaruan Status Jalur Guci</h3>
    <div class="mt-5 grid sm:grid-cols-2 gap-4">
      <label class="block"><span class="text-sm font-semibold">Segmen Rute</span>
        <select class="mt-1.5 w-full rounded-md border border-outline-variant px-3 py-2 text-sm"><option>Slawi – Pertigaan Yomani</option><option>Yomani – Bumijawa</option><option>Bumijawa – Guci</option></select></label>
      <label class="block"><span class="text-sm font-semibold">Kondisi Lalu Lintas</span>
        <select class="mt-1.5 w-full rounded-md border border-outline-variant px-3 py-2 text-sm"><option>🟢 Lancar</option><option>🟡 Padat Sedang</option><option>🔴 Macet Berat</option></select></label>
      <label class="block"><span class="text-sm font-semibold">Cuaca / Suhu</span>
        <input class="mt-1.5 w-full rounded-md border border-outline-variant px-3 py-2 text-sm" value="Cerah, 24°C" /></label>
      <label class="block"><span class="text-sm font-semibold">Okupansi Parkir (%)</span>
        <input type="number" class="mt-1.5 w-full rounded-md border border-outline-variant px-3 py-2 text-sm" value="42" /></label>
      <label class="sm:col-span-2 block"><span class="text-sm font-semibold">Pengumuman (opsional)</span>
        <textarea rows="2" class="mt-1.5 w-full rounded-md border border-outline-variant px-3 py-2 text-sm" placeholder="Contoh: Hujan lebat, disarankan turun sebelum jam 5 sore."></textarea></label>
    </div>
    <div class="mt-5 flex gap-3">
      <button class="rounded-md bg-primary hover:bg-primary-hover text-white font-semibold px-5 py-2.5">💾 Simpan Update</button>
      <button class="rounded-md bg-danger text-white font-semibold px-5 py-2.5">🚨 Kirim Pengumuman Darurat</button>
    </div>
  </div>
  <div class="rounded-lg bg-white p-6 shadow-card">
    <h3 class="font-display font-bold">Log Terbaru</h3>
    <ul class="mt-4 space-y-3 text-sm">
      @foreach([['12:04','Update parkir Guci → 42%','primary'],['11:48','Approve listing "Sate Bang Awi"','tertiary'],['11:12','Takedown ulasan #U-8271','danger'],['10:30','Update cuaca → 24°C Cerah','tertiary']] as $r)
        <li class="flex gap-3"><span class="text-xs font-mono text-on-surface-variant w-12">{{ $r[0] }}</span><span class="w-1.5 h-1.5 rounded-full bg-{{ $r[2] }} mt-2"></span><span class="flex-1">{{ $r[1] }}</span></li>
      @endforeach
    </ul>
  </div>
</div>

<div class="mt-6 rounded-lg bg-white p-6 shadow-card">
  <div class="flex items-center justify-between mb-4">
    <h3 class="font-display font-bold">Antrian Moderasi Konten</h3>
    <div class="flex gap-2 text-xs font-semibold">
      <button class="rounded-full bg-primary text-white px-3 py-1">Semua (12)</button>
      <button class="rounded-full bg-surface-container px-3 py-1">Ulasan (7)</button>
      <button class="rounded-full bg-surface-container px-3 py-1">Listing (5)</button>
    </div>
  </div>
  <table class="w-full text-sm">
    <thead class="text-left text-xs uppercase text-on-surface-variant"><tr><th class="py-2">Konten</th><th>Modul</th><th>Pelapor</th><th>Status</th><th></th></tr></thead>
    <tbody class="divide-y divide-outline-variant/50">
      @foreach([['Ulasan "Pantai Alam Indah"','Wisata','User #2314','Menunggu'],['Listing "Warung Bang X"','Kuliner','Auto-flag','Perlu Verifikasi'],['Ulasan "Villa Guci Sejuk"','Penginapan','User #1187','Menunggu']] as $r)
        <tr><td class="py-3 font-semibold">{{ $r[0] }}</td><td>{{ $r[1] }}</td><td class="text-on-surface-variant">{{ $r[2] }}</td><td><span class="rounded-full bg-warning/20 text-secondary px-2.5 py-0.5 text-xs font-semibold">{{ $r[3] }}</span></td>
          <td class="text-right space-x-1"><button class="rounded-md bg-primary text-white px-3 py-1 text-xs font-semibold">Setujui</button><button class="rounded-md bg-danger text-white px-3 py-1 text-xs font-semibold">Takedown</button></td></tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection