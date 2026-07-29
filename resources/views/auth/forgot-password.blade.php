@extends('layouts.app')
@section('title', 'Lupa Kata Sandi — Jelajah Tegal')
@section('body')
<div class="min-h-screen grid place-items-center px-6">
  <form method="POST" action="{{ url('/forgot-password') }}" class="w-full max-w-md bg-white rounded-lg shadow-card p-8">
    @csrf
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
      <img src="{{ asset('images/logo.png') }}" alt="Logo Jelajah Tegal" class="w-9 h-9 object-contain bg-white rounded-md p-1 border border-outline-variant/30" />
      <span class="font-display font-extrabold">Jelajah Tegal</span>
    </a>
    <h2 class="mt-6 font-display font-extrabold text-2xl">Lupa kata sandi?</h2>
    <p class="mt-2 text-sm text-on-surface-variant">Masukkan email Anda. Kami akan mengirim tautan untuk mengatur ulang sandi.</p>
    @if(session('status'))
      <div class="mt-4 rounded-md bg-success/10 text-success p-3 text-sm">{{ session('status') }}</div>
    @endif
    <label class="block mt-6"><span class="text-sm font-semibold">Email</span>
      <input type="email" name="email" required class="mt-1.5 w-full rounded-md border border-outline-variant bg-white px-4 py-3 text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none" placeholder="nama@email.com" />
    </label>
    <button class="mt-6 w-full rounded-md bg-primary hover:bg-primary-hover text-on-primary font-semibold py-3">Kirim Tautan Reset</button>
    <a href="{{ url('/login') }}" class="mt-4 block text-center text-sm text-tertiary font-semibold hover:underline">← Kembali ke Masuk</a>
  </form>
</div>
@endsection