@extends('layouts.app')
@section('title', 'Masuk — Jelajah Tegal')
@section('body')
<div class="min-h-screen bg-gradient-to-br from-white via-slate-50 to-slate-200 flex flex-col items-center justify-center p-6 relative overflow-hidden">
  
  <!-- Decorative Background Elements -->
  <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-white rounded-full blur-[80px] opacity-60 pointer-events-none translate-x-1/3 -translate-y-1/3"></div>
  <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-slate-100 rounded-full blur-[100px] opacity-70 pointer-events-none -translate-x-1/3 translate-y-1/3"></div>

  <!-- Back to Home -->
  <div class="absolute top-8 left-8 z-10">
    <a href="{{ url('/') }}" class="flex items-center gap-2 text-on-surface-variant hover:text-success transition-colors font-semibold">
      <i data-lucide="arrow-left" class="w-5 h-5"></i> Kembali
    </a>
  </div>

  <div class="w-full max-w-md relative z-10">
    <!-- Logo -->
    <div class="flex flex-col items-center mb-8">
      <a href="{{ url('/') }}" class="group flex flex-col items-center gap-3">
        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm border border-outline-variant/30 flex items-center justify-center group-hover:scale-105 transition-transform">
          <img src="{{ asset('images/logo.png') }}" alt="Logo Jelajah Tegal" class="w-10 h-10 object-contain" />
        </div>
        <span class="font-display font-extrabold text-2xl tracking-tight text-on-surface">Jelajah Tegal</span>
      </a>
      <p class="mt-3 text-on-surface-variant text-center">Masuk ke akun Anda untuk mulai menjelajah.</p>
    </div>

    <!-- Card -->
    <div class="bg-white/80 backdrop-blur-xl rounded-[32px] shadow-card-hover border border-white p-8 sm:p-10">
      <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="space-y-5">
          <label class="block">
            <span class="text-sm font-semibold text-on-surface mb-1.5 block">Email</span>
            <div class="relative">
              <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-outline-variant"></i>
              <input type="email" name="email" required class="w-full rounded-xl border border-outline-variant/50 bg-white/50 pl-11 pr-4 py-3 text-sm focus:border-success focus:ring-2 focus:ring-success/20 outline-none transition-all placeholder:text-outline-variant" placeholder="nama@email.com" />
            </div>
          </label>
          
          <label class="block">
            <div class="flex justify-between items-center mb-1.5">
              <span class="text-sm font-semibold text-on-surface">Kata Sandi</span>
              <a href="{{ url('/forgot-password') }}" class="text-xs font-semibold text-success hover:text-[#059669] hover:underline transition-colors">Lupa sandi?</a>
            </div>
            <div class="relative">
              <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-outline-variant"></i>
              <input type="password" name="password" required class="w-full rounded-xl border border-outline-variant/50 bg-white/50 pl-11 pr-4 py-3 text-sm focus:border-success focus:ring-2 focus:ring-success/20 outline-none transition-all placeholder:text-outline-variant" placeholder="••••••••" />
            </div>
          </label>
          
          <label class="flex items-center gap-2.5 text-sm text-on-surface-variant cursor-pointer group">
            <div class="relative flex items-center justify-center">
                <input type="checkbox" name="remember" class="peer appearance-none w-5 h-5 border border-outline-variant rounded bg-white checked:bg-success checked:border-success transition-all focus:ring-2 focus:ring-success/20 outline-none" />
                <i data-lucide="check" class="absolute w-3.5 h-3.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></i>
            </div>
            <span class="group-hover:text-on-surface transition-colors">Ingat saya di perangkat ini</span>
          </label>
        </div>
        
        <button type="submit" class="mt-8 w-full rounded-xl bg-success hover:bg-[#059669] text-white font-bold py-3.5 shadow-md hover:shadow-lg transition-all active:scale-[0.98]">
          Masuk Sekarang
        </button>
        
        <div class="mt-8 flex items-center gap-4 text-xs text-on-surface-variant font-semibold uppercase tracking-wider">
          <div class="flex-1 h-px bg-outline-variant/30"></div>
          Atau masuk dengan
          <div class="flex-1 h-px bg-outline-variant/30"></div>
        </div>
        
        <div class="mt-6 grid grid-cols-2 gap-4">
          <button type="button" class="flex items-center justify-center gap-2 rounded-xl border border-outline-variant/50 bg-white py-3 text-sm font-semibold text-on-surface hover:bg-surface-container hover:border-outline-variant transition-all shadow-sm">
            <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/><path fill="none" d="M1 1h22v22H1z"/></svg>
            Google
          </button>
          <button type="button" class="flex items-center justify-center gap-2 rounded-xl border border-outline-variant/50 bg-white py-3 text-sm font-semibold text-on-surface hover:bg-surface-container hover:border-outline-variant transition-all shadow-sm">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.04 2.26-.79 3.59-.76 1.48.02 2.76.62 3.54 1.76-3.07 1.83-2.58 5.92.51 7.15-.65 1.63-1.6 3.25-2.72 4.02zm-5.06-13.4c-.11-2.06 1.57-4.04 3.73-4.17.27 2.24-1.78 4.29-3.73 4.17z"/></svg>
            Apple
          </button>
        </div>
      </form>
    </div>
    
    <p class="mt-8 text-center text-sm text-on-surface-variant font-medium">
      Belum punya akun? <a href="{{ url('/register') }}" class="text-success font-bold hover:text-[#059669] hover:underline transition-colors">Daftar sekarang gratis</a>
    </p>
  </div>
</div>
@endsection