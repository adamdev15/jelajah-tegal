@extends('layouts.app')
@section('title', 'Reset Kata Sandi — Jelajah Tegal')
@section('body')
<div class="min-h-screen grid place-items-center px-6">
  <form method="POST" action="{{ url('/reset-password') }}" class="w-full max-w-md bg-white rounded-lg shadow-card p-8">
    @csrf
    <input type="hidden" name="token" value="{{ $token ?? '' }}" />
    <h2 class="font-display font-extrabold text-2xl">Atur ulang sandi</h2>
    <p class="mt-2 text-sm text-on-surface-variant">Buat kata sandi baru yang kuat dan mudah Anda ingat.</p>
    <div class="mt-6 space-y-4">
      <label class="block"><span class="text-sm font-semibold">Email</span>
        <input type="email" name="email" required class="mt-1.5 w-full rounded-md border border-outline-variant bg-white px-4 py-3 text-sm outline-none focus:border-primary" /></label>
      <label class="block"><span class="text-sm font-semibold">Kata Sandi Baru</span>
        <input type="password" name="password" required class="mt-1.5 w-full rounded-md border border-outline-variant bg-white px-4 py-3 text-sm outline-none focus:border-primary" /></label>
      <label class="block"><span class="text-sm font-semibold">Konfirmasi Kata Sandi</span>
        <input type="password" name="password_confirmation" required class="mt-1.5 w-full rounded-md border border-outline-variant bg-white px-4 py-3 text-sm outline-none focus:border-primary" /></label>
    </div>
    <button class="mt-6 w-full rounded-md bg-primary hover:bg-primary-hover text-on-primary font-semibold py-3">Simpan Sandi Baru</button>
  </form>
</div>
@endsection