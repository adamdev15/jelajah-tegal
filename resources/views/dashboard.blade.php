@extends('layouts.main')
@section('title', 'Superadmin')
@section('role_label', 'Superadmin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Plan, prioritize, and accomplish your tasks with ease.')

@section('page_actions')
<div class="flex items-center gap-3 w-full md:w-auto mt-4 md:mt-0">
  <button class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-[#059669] hover:bg-[#047857] text-white px-5 py-2.5 rounded-full font-bold text-sm transition-colors shadow-sm">
    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Mitra
  </button>
  <button class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 px-5 py-2.5 rounded-full font-bold text-sm transition-colors shadow-sm">
    Unduh Laporan
  </button>
</div>
@endsection

@section('content')
<!-- Top Stat Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
  <!-- Primary Card (Dark Green) -->
  <div class="rounded-[24px] bg-gradient-to-br from-[#0c1b14] to-[#042f1f] p-5 shadow-lg relative overflow-hidden flex flex-col justify-between min-h-[160px] text-white">
    <!-- Abstract Decoration -->
    <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-emerald-500 rounded-full blur-3xl opacity-20"></div>
    
    <div class="flex items-start justify-between relative z-10">
      <p class="font-semibold text-sm">GMV Hari Ini</p>
      <button class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors">
        <i data-lucide="arrow-up-right" class="w-4 h-4 text-white"></i>
      </button>
    </div>
    
    <div class="relative z-10">
      <p class="font-display font-bold text-3xl md:text-4xl tracking-tight mb-2">128,4 <span class="text-xl">jt</span></p>
      <div class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-300 px-2.5 py-1 rounded-md text-[10px] font-bold">
        <i data-lucide="trending-up" class="w-3 h-3"></i> Increased from yesterday
      </div>
    </div>
  </div>

  <!-- Secondary Cards (White) -->
  @foreach([
    ['Transaksi','1.284','+8.1%','Increased from yesterday', 'bg-emerald-50 text-emerald-600'],
    ['Mitra Aktif','462','+3','New joined this week', 'bg-emerald-50 text-emerald-600'],
    ['Klaim Menunggu','23','84,2 jt','Needs verification', 'bg-slate-100 text-slate-500']
  ] as $row)
    <div class="rounded-[24px] bg-white border border-slate-100 p-5 shadow-sm relative flex flex-col justify-between min-h-[160px]">
      <div class="flex items-start justify-between">
        <p class="font-semibold text-sm text-slate-800">{{ $row[0] }}</p>
        <button class="w-8 h-8 rounded-full border border-slate-200 hover:bg-slate-50 flex items-center justify-center transition-colors">
          <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-600"></i>
        </button>
      </div>
      
      <div>
        <p class="font-display font-bold text-3xl md:text-4xl tracking-tight text-slate-900 mb-2">{{ $row[1] }}</p>
        <div class="inline-flex items-center gap-1.5 {{ $row[4] }} px-2.5 py-1 rounded-md text-[10px] font-bold">
          <i data-lucide="{{ $loop->last ? 'clock' : 'trending-up' }}" class="w-3 h-3"></i> {{ $row[3] }}
        </div>
      </div>
    </div>
  @endforeach
</div>

<!-- Middle Section -->
<div class="mt-6 grid lg:grid-cols-3 gap-6">
  <!-- Analytics Chart -->
  <div class="lg:col-span-2 rounded-[32px] bg-white border border-slate-100 p-6 md:p-8 shadow-sm">
    <div class="flex items-center justify-between mb-8">
      <h3 class="font-display font-bold text-lg text-slate-800">Transaksi Analytics</h3>
      <select class="text-xs font-semibold rounded-full bg-slate-50 border border-slate-200 px-4 py-2 outline-none focus:border-emerald-500">
        <option>Semua Modul</option>
        <option>Wisata</option>
        <option>Kuliner</option>
      </select>
    </div>
    
    <div class="h-64 flex items-end justify-between gap-2 md:gap-4 px-2">
      <!-- Simulated Bar Chart -->
      @php 
        $days = ['S','M','T','W','T','F','S'];
        $heights = [40, 70, 55, 90, 60, 80, 50]; 
      @endphp
      @foreach($heights as $idx => $h)
        <div class="flex flex-col items-center gap-3 w-full group relative cursor-pointer">
          <!-- Tooltip -->
          <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-slate-800 text-white text-[10px] font-bold px-2 py-1 rounded-md whitespace-nowrap z-10 pointer-events-none">
            {{ $h * 15 }} Transaksi
          </div>
          <!-- Bar -->
          <div class="w-full relative rounded-t-xl bg-slate-100 overflow-hidden transition-all group-hover:bg-slate-200" style="height: 100%; min-height: 200px;">
             <!-- Active Fill -->
             <div class="absolute bottom-0 w-full rounded-t-xl transition-all duration-500 ease-out 
                {{ $idx === 3 ? 'bg-[#059669]' : ($idx === 1 ? 'bg-[#34d399]' : 'bg-slate-200 group-hover:bg-slate-300') }}" 
                style="height: {{ $h }}%">
             </div>
          </div>
          <span class="text-xs font-bold text-slate-400">{{ $days[$idx] }}</span>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Right Column Middle -->
  <div class="space-y-6 flex flex-col">
    <!-- Reminders / Quick Action -->
    <div class="rounded-[32px] bg-white border border-slate-100 p-6 md:p-8 shadow-sm flex-1">
      <h3 class="font-display font-bold text-lg text-slate-800 mb-6">Reminders</h3>
      <h4 class="font-bold text-slate-900 mb-1 text-base">Rapat Evaluasi Disporapar</h4>
      <p class="text-xs font-medium text-slate-500 mb-6">Time : 14.00 - 15.30 WIB</p>
      
      <button class="w-full rounded-full bg-[#059669] hover:bg-[#047857] text-white font-bold py-3.5 shadow-md flex items-center justify-center gap-2 transition-all">
        <i data-lucide="video" class="w-5 h-5"></i> Start Meeting
      </button>
    </div>
    
    <!-- Time Tracker / Status -->
    <div class="rounded-[32px] bg-gradient-to-br from-[#0c1b14] to-[#042f1f] p-6 md:p-8 shadow-lg relative overflow-hidden flex-1 flex flex-col">
       <!-- Wavy Lines Background (Simulated) -->
       <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, #059669 10px, #059669 20px);"></div>
       
       <div class="relative z-10 flex-1 flex flex-col justify-between">
         <h3 class="font-semibold text-white/80 text-sm">Sistem Status</h3>
         <div class="text-center my-4">
           <p class="font-display font-extrabold text-4xl text-white tracking-widest">NORMAL</p>
         </div>
         <div class="flex items-center justify-center gap-4">
            <button class="w-12 h-12 rounded-full bg-white text-[#059669] flex items-center justify-center hover:scale-105 transition-transform">
              <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
            <button class="w-12 h-12 rounded-full bg-danger text-white flex items-center justify-center hover:scale-105 transition-transform">
              <i data-lucide="power" class="w-5 h-5"></i>
            </button>
         </div>
       </div>
    </div>
  </div>
</div>

<!-- Bottom Section -->
<div class="mt-6 grid lg:grid-cols-2 gap-6">
  <!-- Team / Moderasi Ulasan -->
  <div class="rounded-[32px] bg-white border border-slate-100 p-6 md:p-8 shadow-sm">
    <div class="flex items-center justify-between mb-6">
      <h3 class="font-display font-bold text-lg text-slate-800">Moderasi Ulasan</h3>
      <button class="text-xs font-bold px-3 py-1.5 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors">
        Antrian: 12
      </button>
    </div>
    
    <div class="space-y-5">
      @foreach([
        ['Sate Kambing Balibul','Budi Santoso','avatar-1.jpg','bg-amber-100 text-amber-700','Pending'],
        ['Pantai Alam Indah','Siti Aminah','avatar-2.jpg','bg-emerald-100 text-emerald-700','Completed'],
        ['Villa Guci Sejuk','Agus Pratama','avatar-3.jpg','bg-amber-100 text-amber-700','Pending'],
        ['Oleh-oleh Tegal','Dewi Lestari','avatar-4.jpg','bg-emerald-100 text-emerald-700','Completed'],
      ] as $r)
        <div class="flex items-center justify-between group">
          <div class="flex items-center gap-4">
            <!-- Simulated Avatar -->
            <div class="w-10 h-10 rounded-full bg-slate-200 border-2 border-white shadow-sm flex items-center justify-center text-slate-500 font-bold text-xs shrink-0">
              {{ substr($r[1],0,1) }}
            </div>
            <div>
              <p class="font-bold text-sm text-slate-800">{{ $r[1] }}</p>
              <p class="text-xs font-medium text-slate-400">Reviewing on <span class="text-slate-600">{{ $r[0] }}</span></p>
            </div>
          </div>
          <span class="{{ $r[3] }} text-[10px] font-bold px-2.5 py-1 rounded-md">
            {{ $r[4] }}
          </span>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Project Progress / Klaim Menunggu -->
  <div class="rounded-[32px] bg-white border border-slate-100 p-6 md:p-8 shadow-sm flex flex-col">
    <div class="flex items-center justify-between mb-6">
      <h3 class="font-display font-bold text-lg text-slate-800">Status Jalur Guci</h3>
    </div>
    
    <div class="flex-1 flex flex-col items-center justify-center relative">
      <!-- Simulated Donut Chart -->
      <div class="relative w-48 h-48">
        <svg viewBox="0 0 36 36" class="w-full h-full transform -rotate-90">
          <path class="text-slate-100" stroke-width="6" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
          <path class="text-[#059669]" stroke-dasharray="41, 100" stroke-width="6" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
          <span class="font-display font-extrabold text-4xl text-slate-800">41%</span>
          <span class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">Kapasitas</span>
        </div>
      </div>
    </div>
    
    <div class="mt-8 flex items-center justify-center gap-6">
      <div class="flex items-center gap-2">
        <div class="w-2.5 h-2.5 rounded-full bg-[#059669]"></div>
        <span class="text-xs font-bold text-slate-500">Parkir</span>
      </div>
      <div class="flex items-center gap-2">
        <div class="w-2.5 h-2.5 rounded-full bg-slate-800"></div>
        <span class="text-xs font-bold text-slate-500">Villa</span>
      </div>
      <div class="flex items-center gap-2">
        <div class="w-2.5 h-2.5 rounded-full bg-slate-200"></div>
        <span class="text-xs font-bold text-slate-500">Jalan</span>
      </div>
    </div>
  </div>
</div>
@endsection