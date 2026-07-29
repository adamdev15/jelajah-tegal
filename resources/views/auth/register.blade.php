@extends('layouts.app')
@section('title', 'Daftar — Jelajah Tegal')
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

  <div class="w-full max-w-lg relative z-10 my-8">
    <!-- Logo -->
    <div class="flex flex-col items-center mb-6">
      <a href="{{ url('/') }}" class="group flex flex-col items-center gap-3">
        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm border border-outline-variant/30 flex items-center justify-center group-hover:scale-105 transition-transform">
          <img src="{{ asset('images/logo.png') }}" alt="Logo Jelajah Tegal" class="w-10 h-10 object-contain" />
        </div>
        <span class="font-display font-extrabold text-2xl tracking-tight text-on-surface">Buat Akun Baru</span>
      </a>
      <p class="mt-2 text-on-surface-variant text-center">Bergabunglah dan mulai petualangan Anda di Tegal.</p>
    </div>

    <!-- Card -->
    <div class="bg-white/80 backdrop-blur-xl rounded-[32px] shadow-card-hover border border-white p-8 sm:p-10">
      <form method="POST" action="{{ url('/register') }}">
        @csrf
        
        <div class="mb-6 flex p-1 bg-surface-container/50 rounded-xl border border-outline-variant/30">
          <button type="button" class="flex-1 py-2.5 rounded-lg bg-white shadow-sm font-bold text-success text-sm transition-all">Wisatawan</button>
          <button type="button" class="flex-1 py-2.5 rounded-lg font-semibold text-on-surface-variant hover:text-on-surface text-sm transition-all">Mitra Bisnis</button>
        </div>

        <div class="space-y-5">
          <label class="block">
            <span class="text-sm font-semibold text-on-surface mb-1.5 block">Nama Lengkap</span>
            <div class="relative">
              <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-outline-variant"></i>
              <input type="text" name="name" required class="w-full rounded-xl border border-outline-variant/50 bg-white/50 pl-11 pr-4 py-3 text-sm focus:border-success focus:ring-2 focus:ring-success/20 outline-none transition-all placeholder:text-outline-variant" placeholder="John Doe" />
            </div>
          </label>

          <label class="block">
            <span class="text-sm font-semibold text-on-surface mb-1.5 block">Email</span>
            <div class="relative">
              <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-outline-variant"></i>
              <input type="email" name="email" required class="w-full rounded-xl border border-outline-variant/50 bg-white/50 pl-11 pr-4 py-3 text-sm focus:border-success focus:ring-2 focus:ring-success/20 outline-none transition-all placeholder:text-outline-variant" placeholder="nama@email.com" />
            </div>
          </label>
          
          <label class="block">
            <span class="text-sm font-semibold text-on-surface mb-1.5 block">Nomor HP</span>
            <div class="relative">
              <i data-lucide="phone" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-outline-variant"></i>
              <input type="tel" name="phone" class="w-full rounded-xl border border-outline-variant/50 bg-white/50 pl-11 pr-4 py-3 text-sm focus:border-success focus:ring-2 focus:ring-success/20 outline-none transition-all placeholder:text-outline-variant" placeholder="0812xxxxxxxx" />
            </div>
          </label>

          <div class="grid sm:grid-cols-2 gap-4">
            <label class="block">
              <span class="text-sm font-semibold text-on-surface mb-1.5 block">Kata Sandi</span>
              <div class="relative">
                <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-outline-variant"></i>
                <input type="password" name="password" required class="w-full rounded-xl border border-outline-variant/50 bg-white/50 pl-11 pr-4 py-3 text-sm focus:border-success focus:ring-2 focus:ring-success/20 outline-none transition-all placeholder:text-outline-variant" placeholder="••••••••" />
              </div>
            </label>
            <label class="block">
              <span class="text-sm font-semibold text-on-surface mb-1.5 block">Konfirmasi Sandi</span>
              <div class="relative">
                <i data-lucide="lock-keyhole" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-outline-variant"></i>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-outline-variant/50 bg-white/50 pl-11 pr-4 py-3 text-sm focus:border-success focus:ring-2 focus:ring-success/20 outline-none transition-all placeholder:text-outline-variant" placeholder="••••••••" />
              </div>
            </label>
          </div>
          
          <label class="flex items-start gap-2.5 text-sm text-on-surface-variant cursor-pointer group mt-2">
            <div class="relative flex items-center justify-center shrink-0 mt-0.5">
                <input type="checkbox" required class="peer appearance-none w-5 h-5 border border-outline-variant rounded bg-white checked:bg-success checked:border-success transition-all focus:ring-2 focus:ring-success/20 outline-none" />
                <i data-lucide="check" class="absolute w-3.5 h-3.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"></i>
            </div>
            <span class="group-hover:text-on-surface transition-colors leading-relaxed">
              Saya setuju dengan <a href="#" class="text-success font-bold hover:underline">Syarat & Ketentuan</a> serta <a href="#" class="text-success font-bold hover:underline">Kebijakan Privasi</a>.
            </span>
          </label>
        </div>
        
        <button type="submit" class="mt-8 w-full rounded-xl bg-success hover:bg-[#059669] text-white font-bold py-3.5 shadow-md hover:shadow-lg transition-all active:scale-[0.98]">
          Buat Akun Gratis
        </button>
      </form>
    </div>
    
    <p class="mt-8 text-center text-sm text-on-surface-variant font-medium mb-6">
      Sudah punya akun? <a href="{{ url('/login') }}" class="text-success font-bold hover:text-[#059669] hover:underline transition-colors">Masuk di sini</a>
    </p>
  </div>
</div>
@endsection