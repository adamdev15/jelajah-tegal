@extends('layouts.main')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Aktivitas')
@section('role_label', ucfirst($role ?? 'Konsumen'))

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl shadow-card p-6 border border-outline-variant/30">
        <h3 class="text-on-surface-variant text-sm font-semibold mb-2">Total Transaksi</h3>
        <p class="text-3xl font-display font-extrabold text-primary">0</p>
    </div>
    <div class="bg-white rounded-xl shadow-card p-6 border border-outline-variant/30">
        <h3 class="text-on-surface-variant text-sm font-semibold mb-2">Notifikasi Aktif</h3>
        <p class="text-3xl font-display font-extrabold text-secondary">0</p>
    </div>
    <div class="bg-white rounded-xl shadow-card p-6 border border-outline-variant/30">
        <h3 class="text-on-surface-variant text-sm font-semibold mb-2">Pembaruan Sistem</h3>
        <p class="text-3xl font-display font-extrabold text-tertiary">0</p>
    </div>
</div>

<div class="mt-8 bg-white rounded-xl shadow-card border border-outline-variant/30 p-6">
    <h2 class="text-xl font-display font-bold text-on-surface mb-4">Aktivitas Terbaru</h2>
    <div class="text-on-surface-variant text-sm">
        {{ __("You're logged in as ") }} <strong>{{ ucfirst($role ?? 'konsumen') }}</strong>!
    </div>
</div>
@endsection
