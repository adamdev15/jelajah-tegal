@extends('layouts.app')
@section('title', 'Jelajah Tegal — Temukan, Rencanakan, Jelajahi')
@section('body')
<div class="min-h-screen font-sans text-on-surface bg-surface selection:bg-primary/20 selection:text-primary">
  {{-- NAVBAR --}}
  <header class="fixed top-0 inset-x-0 z-50 transition-all duration-300" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)" :class="{'bg-white/95 backdrop-blur-md border-b border-outline-variant/30 shadow-sm py-3': scrolled, 'bg-transparent py-5': !scrolled}">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 flex items-center justify-between">
      <a href="{{ url('/') }}" class="flex items-center gap-3 group">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Jelajah Tegal" class="w-10 h-10 object-contain group-hover:scale-105 transition-transform" />
        <span class="font-display font-extrabold text-xl tracking-tight transition-colors" :class="scrolled ? 'text-on-surface' : 'text-white'">Jelajah Tegal</span>
      </a>
      <nav class="hidden lg:flex items-center gap-8 font-medium text-sm transition-colors" :class="scrolled ? 'text-on-surface-variant' : 'text-white/90'">
        <a href="#kategori" class="hover:text-primary transition-colors">Kategori</a>
        <a href="#destinasi" class="hover:text-primary transition-colors">Destinasi</a>
        <a href="#kuliner" class="hover:text-primary transition-colors">Kuliner</a>
        <a href="#event" class="hover:text-primary transition-colors">Event</a>
        <a href="#penginapan" class="hover:text-primary transition-colors">Penginapan</a>
      </nav>
      <div class="flex items-center gap-4">
        @auth
          <a href="{{ url('/dashboard') }}" class="text-sm font-bold px-5 py-2.5 rounded-full text-white bg-success hover:bg-[#059669] transition-colors shadow-float">Dashboard</a>
        @else
          <a href="{{ url('/login') }}" class="hidden sm:block text-sm font-bold transition-colors hover:text-primary" :class="scrolled ? 'text-on-surface' : 'text-white'">Masuk</a>
          <a href="{{ url('/register') }}" class="text-sm font-bold px-6 py-2.5 rounded-full shadow-float hover:-translate-y-0.5 transition-all bg-success text-white hover:bg-[#059669]">Daftar</a>
        @endauth
      </div>
    </div>
  </header>

  <style>
    html { scroll-behavior: smooth; }
    .fade-up { opacity: 0; transform: translateY(30px); transition: opacity 0.8s ease-out, transform 0.8s ease-out; }
    .in-view { opacity: 1; transform: translateY(0); }
  </style>

  {{-- 1. HERO SECTION --}}
  <section class="relative min-h-[90vh] flex items-center justify-center pt-20 overflow-hidden fade-up in-view">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="https://storage.googleapis.com/gpt-engineer-file-uploads/982922f8-682f-43c3-86c6-6cffcecb12b1/image-gen/f552abe6-154d-451f-be66-2f9f421edfa6?X-Goog-Algorithm=GOOG4-RSA-SHA256&X-Goog-Credential=go-api%40lovable-core-prod.iam.gserviceaccount.com%2F20260728%2Fauto%2Fstorage%2Fgoog4_request&X-Goog-Date=20260728T234153Z&X-Goog-Expires=3599&X-Goog-Signature=3ba6ed6600378317dd6667450bbf401f036dd340c58974963bf8142b58f6e4784fcf19a55fcc8a61d952e3b23376e58daf894f48fe94522fac042cc09552aefd8a41b21d8edd182ffda483238cd996e0a119a696550d3ecb84ee54dcf6ee4261bee495783e9634080e2996a4c66f2d7e081a0c8df522769996532fda983f3375e1954a4f692bab85fa4b896a3ae280983add93763a5976bbcd4eabe466b9e58962038450b8b0f9c645757fbe35087d65cd281d7f5784baf7e9b7be24e4ace856294f62bc7ef0585e26fb65ff938322d022e8105047856d6e4e95f52a9c5ec530eb8801d9f0d33d9fc276a0af41c401c020f37f9b8325a8f30a0430d1b7402403&X-Goog-SignedHeaders=host" alt="Panorama Tegal" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/30 to-white"></div>
    </div>
    
    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center mt-10">
      <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs md:text-sm font-semibold mb-6">
        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-warning"></i>
        One Stop Tourism Platform Kabupaten Tegal
      </span>
      <h1 class="font-display font-extrabold text-4xl md:text-6xl text-white leading-[1.1] tracking-tight mb-3">
        Temukan Pesona<br/>
        <span class="text-primary">Kabupaten Tegal</span>
      </h1>
      <p class="text-sm md:text-base text-white/90 max-w-2xl mx-auto font-medium mb-8">
        Wisata &bull; Kuliner &bull; Hotel &bull; Event &bull; UMKM &mdash; semua dalam satu aplikasi.
      </p>
      
      <div class="flex items-center justify-center gap-3 mb-12">
        <a href="#kategori" class="bg-success hover:bg-[#059669] text-white px-6 py-2.5 rounded-full font-semibold text-sm transition-colors shadow-md">Jelajahi Sekarang</a>
        <a href="#destinasi" class="bg-transparent border border-white/50 hover:bg-white/10 text-white px-6 py-2.5 rounded-full font-semibold text-sm transition-colors backdrop-blur-sm">Lihat Destinasi</a>
      </div>

      <!-- Search Bar -->
      <form action="{{ url('/wisata') }}" method="GET" class="max-w-4xl mx-auto bg-white rounded-full p-2 flex items-center shadow-2xl">
        <div class="flex-1 px-4 sm:px-6 border-r border-outline-variant/30 flex items-center gap-3 text-left">
            <i data-lucide="map-pin" class="w-5 h-5 text-success"></i>
            <div class="w-full">
                <p class="text-[10px] font-bold uppercase text-on-surface-variant">Destinasi</p>
                <input type="text" name="q" placeholder="Mau kemana?" class="w-full bg-transparent border-none p-0 focus:ring-0 text-on-surface font-semibold text-sm placeholder:text-outline-variant placeholder:font-normal" />
            </div>
        </div>
        <div class="flex-1 px-4 sm:px-6 border-r border-outline-variant/30 items-center gap-3 text-left hidden sm:flex">
            <i data-lucide="calendar" class="w-5 h-5 text-success"></i>
            <div class="w-full">
                <p class="text-[10px] font-bold uppercase text-on-surface-variant">Tanggal</p>
                <input type="text" placeholder="Pilih tanggal" class="w-full bg-transparent border-none p-0 focus:ring-0 text-on-surface font-semibold text-sm placeholder:text-outline-variant placeholder:font-normal" />
            </div>
        </div>
        <div class="flex-1 px-4 sm:px-6 items-center gap-3 text-left hidden md:flex">
            <i data-lucide="users" class="w-5 h-5 text-success"></i>
            <div class="w-full">
                <p class="text-[10px] font-bold uppercase text-on-surface-variant">Pengunjung</p>
                <select class="w-full bg-transparent border-none p-0 focus:ring-0 text-on-surface font-semibold text-sm cursor-pointer">
                    <option>2 orang</option>
                    <option>1 orang</option>
                    <option>3 orang</option>
                    <option>4+ orang</option>
                </select>
            </div>
        </div>
        <button type="submit" class="h-12 px-6 rounded-full bg-success hover:bg-[#059669] text-white flex items-center justify-center gap-2 flex-shrink-0 transition-colors shadow-sm cursor-pointer ml-2">
            <i data-lucide="search" class="w-4 h-4 text-white font-bold"></i> <span class="font-bold text-sm hidden sm:block">Cari</span>
        </button>
      </form>
    </div>
  </section>

  {{-- 2. KATEGORI WISATA --}}
  <section id="kategori" class="py-12 -mt-16 relative z-20 fade-up">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-white rounded-2xl shadow-card-hover p-8 border border-outline-variant/20 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-6 justify-items-center">
            @php
            $categories = [
                ['Alam', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?q=80&w=200&auto=format&fit=crop'], 
                ['Pantai', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200&auto=format&fit=crop'], 
                ['Gunung', 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=200&auto=format&fit=crop'], 
                ['Air Terjun', 'https://images.unsplash.com/photo-1433838552652-f9a46b332c40?q=80&w=200&auto=format&fit=crop'],
                ['Budaya', 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=200&auto=format&fit=crop'], 
                ['Religi', 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=200&auto=format&fit=crop'], 
                ['Kuliner', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=200&auto=format&fit=crop'], 
                ['Belanja', 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=200&auto=format&fit=crop']
            ];
            @endphp
            @foreach($categories as [$name, $img])
            <a href="{{ url('/wisata?kategori='.strtolower($name)) }}" class="flex flex-col items-center gap-3 group">
                <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-transparent group-hover:border-primary transition-all shadow-sm">
                    <img src="{{$img}}" alt="{{$name}}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                </div>
                <span class="text-sm font-semibold text-on-surface-variant group-hover:text-primary transition-colors">{{$name}}</span>
            </a>
            @endforeach
        </div>
    </div>
  </section>

  {{-- 3. DESTINASI POPULER --}}
  <section id="destinasi" class="py-20 fade-up">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="eyebrow text-primary mb-2">Destinasi Pilihan</p>
                <h2 class="font-display font-extrabold text-3xl md:text-4xl tracking-tight">Eksplorasi Keindahan Tegal</h2>
            </div>
            <a href="#" class="hidden sm:flex items-center gap-1 font-semibold text-primary hover:text-primary-hover">Lihat Semua <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
        
        <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
            @php
            $destinations = [
                ['Pemandian Air Panas Guci', 'Bumijawa', '4.8', 'Rp 15.000', 'https://tse1.mm.bing.net/th/id/OIP.YLj5CVvdxnDHFLvUp-NKDgHaFj?r=0&rs=1&pid=ImgDetMain&o=7&rm=3'],
                ['Pantai Alam Indah', 'Tegal Timur', '4.5', 'Rp 5.000', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=600&auto=format&fit=crop'],
                ['Waduk Cacaban', 'Kedungbanteng', '4.6', 'Rp 10.000', 'https://images.unsplash.com/photo-1437482078695-73f5ca6c96e2?q=80&w=600&auto=format&fit=crop'],
                ['Curug Putri', 'Bumijawa', '4.7', 'Rp 5.000', 'https://images.unsplash.com/photo-1433838552652-f9a46b332c40?q=80&w=600&auto=format&fit=crop'],
            ];
            @endphp
            
            @foreach($destinations as [$name, $loc, $rating, $price, $img])
            <div class="group cursor-pointer">
                <div class="relative w-full aspect-[4/5] rounded-2xl overflow-hidden mb-4 shadow-card">
                    <img src="{{$img}}" alt="{{$name}}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <button class="absolute top-4 right-4 p-2 rounded-full bg-white/20 backdrop-blur hover:bg-white hover:text-danger text-white transition-colors">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </button>
                    <div class="absolute bottom-4 left-4 right-4 text-white">
                        <h3 class="font-display font-bold text-lg leading-tight mb-1">{{$name}}</h3>
                        <p class="text-sm text-white/80 flex items-center gap-1"><i data-lucide="map-pin" class="w-3 h-3"></i> {{$loc}}</p>
                    </div>
                </div>
                <div class="flex justify-between items-center px-1">
                    <div>
                        <span class="font-bold text-on-surface">{{$price}}</span>
                        <span class="text-xs text-on-surface-variant">/orang</span>
                    </div>
                    <div class="flex items-center gap-1 text-sm font-semibold">
                        <i data-lucide="star" class="w-4 h-4 fill-warning text-warning"></i> {{$rating}}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
  </section>

  {{-- 4. KULINER KHAS TEGAL --}}
  <section id="kuliner" class="py-20 bg-surface-container fade-up">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="eyebrow text-secondary mb-2">Cita Rasa Lokal</p>
            <h2 class="font-display font-extrabold text-3xl md:text-4xl tracking-tight mb-4">Kuliner Legendaris Tegal</h2>
            <p class="text-on-surface-variant">Nikmati aneka sajian kuliner khas Tegal yang menggugah selera, dari sate kambing muda hingga kehangatan teh poci mendoan.</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
            $kuliners = [
                [
                    'Sate Kambing Muda Balibul',
                    'Kuliner legendaris khas Tegal yang menggunakan daging kambing muda berusia di bawah lima bulan. Teksturnya empuk, cita rasanya gurih.',
                    'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=600&auto=format&fit=crop'
                ],
                [
                    'Tahu Aci & Teh Poci',
                    'Perpaduan camilan khas Tegal berupa tahu berisi adonan aci yang renyah di luar dan kenyal di dalam, semakin nikmat disantap bersama segelas Teh Poci.',
                    'https://www.harapanrakyat.com/wp-content/uploads/2024/09/Raih-Keuntungan-Melalui-Usaha-Tahu-Aci.jpg'
                ],
                [
                    'Kupat Glabed',
                    'Hidangan tradisional khas Tegal yang terdiri dari ketupat dengan kuah santan kental berwarna kuning yang kaya rempah.',
                    'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?q=80&w=600&auto=format&fit=crop'
                ],
                [
                    'Warteg Otentik Tegal',
                    'Ikon kuliner Indonesia yang berasal dari Tegal. Menawarkan beragam pilihan masakan rumahan dengan cita rasa autentik.',
                    'https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=600&auto=format&fit=crop'
                ],
                [
                    'Rujak Teplak',
                    'Rujak khas Tegal dengan sayuran rebus dan sambal unik berbahan dasar singkong rebus yang dihaluskan bersama bumbu rahasia.',
                    'https://salsawisata.com/wp-content/uploads/2023/06/Rujak-Teplak.jpg'
                ],
                [
                    'Nasi Bogana',
                    'Nasi berlauk opor ayam suwir, dendeng, sambal goreng ati, dan telur pindang yang dibungkus dengan daun pisang harum.',
                    'https://images.unsplash.com/photo-1604908177453-7462950a6a3b?q=80&w=600&auto=format&fit=crop'
                ],
            ];
            @endphp
            @foreach($kuliners as [$name, $desc, $img])
            <div class="flex flex-col bg-white rounded-2xl overflow-hidden shadow-card hover:shadow-card-hover transition-shadow group cursor-pointer border border-outline-variant/30">
                <div class="w-full h-48 relative overflow-hidden flex-shrink-0">
                    <img src="{{$img}}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                </div>
                <div class="p-6 flex flex-col flex-1 justify-between">
                    <div>
                        <h3 class="font-display font-bold text-xl mb-2 line-clamp-1">{{$name}}</h3>
                        <p class="text-on-surface-variant text-sm mb-4 line-clamp-3">{{$desc}}</p>
                    </div>
                    <a href="#" class="font-semibold text-secondary hover:text-secondary-hover text-sm flex items-center gap-1 mt-auto">Cari Lokasi <i data-lucide="chevron-right" class="w-4 h-4"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
  </section>

  {{-- 5. PENGINAPAN --}}
  <section id="penginapan" class="py-24 bg-white fade-up">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-10">
            <span class="inline-block bg-success/20 text-success text-[11px] font-bold px-3 py-1 rounded-full mb-3 uppercase tracking-wider">Penginapan</span>
            <h2 class="font-display font-extrabold text-3xl md:text-4xl lg:text-[40px] text-on-surface mb-3 tracking-tight">Tempat menginap terbaik</h2>
            <p class="text-on-surface-variant text-base md:text-lg">Dari lodge mewah hingga homestay dengan pemandangan sawah</p>
        </div>

        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <button class="bg-success text-white px-5 py-2 rounded-full font-semibold text-sm shadow-md transition-all">Hotel</button>
            <button class="bg-white border border-outline-variant/50 text-on-surface-variant hover:border-success/50 hover:text-success px-5 py-2 rounded-full font-semibold text-sm transition-all">Villa</button>
            <button class="bg-white border border-outline-variant/50 text-on-surface-variant hover:border-success/50 hover:text-success px-5 py-2 rounded-full font-semibold text-sm transition-all">Homestay</button>
            <button class="bg-white border border-outline-variant/50 text-on-surface-variant hover:border-success/50 hover:text-success px-5 py-2 rounded-full font-semibold text-sm transition-all">Guest House</button>
            <button class="bg-white border border-outline-variant/50 text-on-surface-variant hover:border-success/50 hover:text-success px-5 py-2 rounded-full font-semibold text-sm transition-all">Camping</button>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            <!-- Card 1 -->
            <div class="bg-white rounded-[32px] border border-outline-variant/30 p-2.5 shadow-sm hover:shadow-card-hover transition-all group flex flex-col">
                <div class="relative w-full h-64 rounded-[24px] overflow-hidden mb-5">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Slamet Mountain Lodge" />
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur text-on-surface text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">Hotel</div>
                </div>
                <div class="px-3 pb-3 flex flex-col flex-1">
                    <div class="flex items-start justify-between gap-2 mb-1.5">
                        <h3 class="font-bold text-on-surface text-lg truncate">Slamet Mountain Lodge</h3>
                        <div class="flex items-center gap-1 text-warning shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-warning"></i>
                            <span class="font-bold text-sm text-on-surface">4.9</span>
                        </div>
                    </div>
                    <div class="flex gap-1 mb-5">
                        @for($i=0; $i<5; $i++)
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-warning text-warning"></i>
                        @endfor
                    </div>
                    <div class="flex flex-wrap gap-2 mb-8">
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="waves" class="w-3.5 h-3.5"></i> Pool</span>
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="wifi" class="w-3.5 h-3.5"></i> Wifi</span>
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="coffee" class="w-3.5 h-3.5"></i> Breakfast</span>
                    </div>
                    <div class="border-t border-outline-variant/30 pt-4 flex items-center justify-between mt-auto">
                        <div>
                            <span class="text-[10px] text-on-surface-variant font-bold uppercase tracking-wider block mb-0.5">Mulai</span>
                            <div class="font-bold text-on-surface text-base">Rp 1.250.000<span class="text-xs text-on-surface-variant font-normal">/malam</span></div>
                        </div>
                        <button class="bg-success hover:bg-[#059669] text-white font-bold py-2.5 px-6 rounded-full text-[13px] transition-colors shadow-sm">Booking</button>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-[32px] border border-outline-variant/30 p-2.5 shadow-sm hover:shadow-card-hover transition-all group flex flex-col">
                <div class="relative w-full h-64 rounded-[24px] overflow-hidden mb-5">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Villa Guci Paradise" />
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur text-on-surface text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">Villa</div>
                </div>
                <div class="px-3 pb-3 flex flex-col flex-1">
                    <div class="flex items-start justify-between gap-2 mb-1.5">
                        <h3 class="font-bold text-on-surface text-lg truncate">Villa Guci Paradise</h3>
                        <div class="flex items-center gap-1 text-warning shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-warning"></i>
                            <span class="font-bold text-sm text-on-surface">4.7</span>
                        </div>
                    </div>
                    <div class="flex gap-1 mb-5">
                        @for($i=0; $i<4; $i++)
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-warning text-warning"></i>
                        @endfor
                    </div>
                    <div class="flex flex-wrap gap-2 mb-8">
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="waves" class="w-3.5 h-3.5"></i> Pool</span>
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="wifi" class="w-3.5 h-3.5"></i> Wifi</span>
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="chef-hat" class="w-3.5 h-3.5"></i> Kitchen</span>
                    </div>
                    <div class="border-t border-outline-variant/30 pt-4 flex items-center justify-between mt-auto">
                        <div>
                            <span class="text-[10px] text-on-surface-variant font-bold uppercase tracking-wider block mb-0.5">Mulai</span>
                            <div class="font-bold text-on-surface text-base">Rp 950.000<span class="text-xs text-on-surface-variant font-normal">/malam</span></div>
                        </div>
                        <button class="bg-success hover:bg-[#059669] text-white font-bold py-2.5 px-6 rounded-full text-[13px] transition-colors shadow-sm">Booking</button>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-[32px] border border-outline-variant/30 p-2.5 shadow-sm hover:shadow-card-hover transition-all group flex flex-col">
                <div class="relative w-full h-64 rounded-[24px] overflow-hidden mb-5">
                    <img src="https://images.unsplash.com/photo-1582662058693-e478546b7a97?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Cempaka Homestay" />
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur text-on-surface text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">Homestay</div>
                </div>
                <div class="px-3 pb-3 flex flex-col flex-1">
                    <div class="flex items-start justify-between gap-2 mb-1.5">
                        <h3 class="font-bold text-on-surface text-lg truncate">Cempaka Homestay</h3>
                        <div class="flex items-center gap-1 text-warning shrink-0">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-warning"></i>
                            <span class="font-bold text-sm text-on-surface">4.6</span>
                        </div>
                    </div>
                    <div class="flex gap-1 mb-5">
                        @for($i=0; $i<3; $i++)
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-warning text-warning"></i>
                        @endfor
                    </div>
                    <div class="flex flex-wrap gap-2 mb-8">
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="wifi" class="w-3.5 h-3.5"></i> Wifi</span>
                        <span class="bg-success/15 text-success text-[11px] font-bold px-2.5 py-1 rounded-md flex items-center gap-1.5"><i data-lucide="coffee" class="w-3.5 h-3.5"></i> Breakfast</span>
                    </div>
                    <div class="border-t border-outline-variant/30 pt-4 flex items-center justify-between mt-auto">
                        <div>
                            <span class="text-[10px] text-on-surface-variant font-bold uppercase tracking-wider block mb-0.5">Mulai</span>
                            <div class="font-bold text-on-surface text-base">Rp 350.000<span class="text-xs text-on-surface-variant font-normal">/malam</span></div>
                        </div>
                        <button class="bg-success hover:bg-[#059669] text-white font-bold py-2.5 px-6 rounded-full text-[13px] transition-colors shadow-sm">Booking</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>

  {{-- 6. PAKET WISATA AI --}}
  <section class="py-12 bg-white fade-up">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-primary-container rounded-[32px] p-8 lg:p-12 flex flex-col justify-center relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 opacity-10">
                <i data-lucide="bot" class="w-[400px] h-[400px] text-primary"></i>
            </div>
            <div class="relative z-10 max-w-2xl">
                <p class="eyebrow text-primary-hover mb-3">Inovasi Jelajah Tegal</p>
                <h2 class="font-display font-extrabold text-3xl md:text-4xl mb-5 text-primary-hover">AI Trip Planner</h2>
                <p class="text-on-surface-variant mb-8 text-lg">Bingung menyusun jadwal? Biarkan kecerdasan buatan kami membuat itinerary perjalanan multi-hari khusus untuk Anda, lengkap dengan rute optimal dan estimasi biaya.</p>
                <button class="bg-primary hover:bg-primary-hover text-white font-bold py-3.5 px-8 rounded-full shadow-float flex items-center gap-2 transition-transform hover:-translate-y-1">
                    Mulai Buat Itinerary <i data-lucide="sparkles" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </div>
  </section>

  {{-- 7. EVENT DAN FESTIVAL --}}
  <section id="event" class="py-16 bg-surface fade-up">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-center">
            
            <!-- Left: Featured Event -->
            <div class="lg:w-5/12 relative group cursor-pointer w-full">
                <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop" class="w-full h-[350px] lg:h-[480px] object-cover rounded-[32px] shadow-sm group-hover:shadow-md transition-shadow" alt="Festival Budaya" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent rounded-[32px]"></div>
                
                <div class="absolute bottom-5 left-5 right-5 md:bottom-6 md:left-6 md:right-6 bg-white/95 backdrop-blur-sm rounded-2xl p-5 shadow-lg transform transition-transform group-hover:-translate-y-1 border border-white/50">
                    <span class="text-success font-bold text-[11px] uppercase tracking-wider mb-1.5 block">Event Minggu Ini</span>
                    <h3 class="font-display font-extrabold text-xl md:text-2xl text-on-surface">Festival Budaya Tegalan 2026</h3>
                </div>
            </div>

            <!-- Right: Event List -->
            <div class="lg:w-7/12 flex flex-col justify-center w-full">
                <h2 class="font-display font-extrabold text-2xl md:text-3xl lg:text-4xl text-on-surface mb-3 tracking-tight leading-tight">Jangan lewatkan event menarik</h2>
                <p class="text-on-surface-variant text-base md:text-lg mb-8">Agenda festival, konser, dan lomba di Kabupaten Tegal</p>

                <div class="flex flex-col gap-3 md:gap-4">
                    @php
                    $eventList = [
                        ['12 Aug', 'Festival', 'Festival Budaya Tegalan', 'Alun-alun Slawi'],
                        ['20 Aug', 'Konser', 'Konser Musik Kemerdekaan', 'GOR Trisanja'],
                        ['05 Sep', 'Pameran', 'Pameran UMKM Kabupaten Tegal', 'Rita Mall'],
                        ['15 Sep', 'Lomba', 'Lomba Perahu Hias Tegal', 'Pantai Alam Indah'],
                    ];
                    @endphp

                    @foreach($eventList as [$date, $badge, $title, $location])
                    <a href="#" class="flex items-center gap-4 p-4 md:p-5 bg-white border border-outline-variant/30 rounded-2xl hover:border-success/40 hover:shadow-sm transition-all group">
                        <div class="w-12 h-12 rounded-full bg-success/10 flex items-center justify-center text-success flex-shrink-0 group-hover:bg-success/20 transition-colors">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-success font-bold text-[13px]">{{$date}}</span>
                                <span class="bg-surface-container text-on-surface-variant text-[11px] font-semibold px-2 py-0.5 rounded-full">{{$badge}}</span>
                            </div>
                            <h4 class="font-bold text-on-surface text-base mb-0.5 truncate">{{$title}}</h4>
                            <p class="text-[13px] text-on-surface-variant truncate">{{$location}}</p>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-on-surface-variant group-hover:text-success transition-colors"></i>
                    </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
  </section>

  {{-- 8. TESTIMONI & 9. STATISTIK --}}
  <section class="py-20 fade-up">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <!-- Statistik -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 py-10 border-b border-outline-variant/30 mb-16">
            <div><p class="font-display font-extrabold text-4xl text-primary mb-2">120+</p><p class="text-sm font-semibold text-on-surface-variant">Destinasi</p></div>
            <div><p class="font-display font-extrabold text-4xl text-primary mb-2">350+</p><p class="text-sm font-semibold text-on-surface-variant">Mitra UMKM</p></div>
            <div><p class="font-display font-extrabold text-4xl text-primary mb-2">5K+</p><p class="text-sm font-semibold text-on-surface-variant">Wisatawan Bulanan</p></div>
            <div><p class="font-display font-extrabold text-4xl text-primary mb-2">85+</p><p class="text-sm font-semibold text-on-surface-variant">Penginapan</p></div>
        </div>

        <!-- Testimoni -->
        <h2 class="font-display font-extrabold text-3xl mb-10">Kata Mereka Tentang Jelajah Tegal</h2>
        <div class="grid md:grid-cols-3 gap-6 text-left">
            @foreach(range(1,3) as $t)
            <div class="bg-surface-container rounded-2xl p-6 relative">
                <i data-lucide="quote" class="absolute top-6 right-6 w-8 h-8 text-outline-variant/30"></i>
                <div class="flex gap-1 mb-4 text-warning">
                    @foreach(range(1,5) as $s) <i data-lucide="star" class="w-4 h-4 fill-current"></i> @endforeach
                </div>
                <p class="text-on-surface-variant italic mb-6">"Aplikasinya sangat membantu! Saya pakai AI planner-nya dan jadwal liburan 3 hari ke Guci dan kota tersusun rapi. Mantap!"</p>
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name=User+{{$t}}&background=059669&color=fff" class="w-10 h-10 rounded-full" />
                    <div><p class="font-bold text-sm">Budi Santoso</p><p class="text-xs text-on-surface-variant">Wisatawan asal Jakarta</p></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
  </section>

  {{-- 10. CALL TO ACTION --}}
  <section class="py-16 bg-surface fade-up">
    <div class="max-w-6xl mx-auto px-6">
        <div class="bg-white rounded-[32px] border border-outline-variant/30 px-6 py-10 md:px-10 lg:px-14 lg:py-12 shadow-sm relative overflow-hidden flex flex-col lg:flex-row items-center gap-8 lg:gap-12">
            <!-- Background Ornaments -->
            <div class="absolute -top-20 -right-10 w-[350px] h-[350px] bg-primary/10 rounded-full z-0"></div>
            <div class="absolute -bottom-24 -left-10 w-[300px] h-[300px] bg-orange-50 rounded-full z-0"></div>

            <!-- Text Content -->
            <div class="lg:w-1/2 relative z-10 flex flex-col items-start">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success text-[11px] font-bold mb-5 border border-success/20">
                    <i data-lucide="sparkles" class="w-3 h-3"></i> Segera hadir
                </span>
                <h2 class="font-display font-extrabold text-3xl md:text-4xl text-on-surface leading-[1.15] mb-4 tracking-tight">
                    Siap menjelajahi<br class="hidden sm:block" />Kabupaten Tegal?
                </h2>
                <p class="text-on-surface-variant text-base leading-relaxed mb-6 max-w-sm">
                    Download aplikasi Jelajah Tegal untuk pengalaman terbaik menemukan wisata, kuliner, hotel dan event favoritmu.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                    <button class="w-full sm:w-auto px-6 py-3 rounded-full bg-[#10b981] hover:bg-[#059669] text-white font-bold text-[15px] shadow-md transition-colors">
                        Download App
                    </button>
                    <a href="#kategori" class="w-full sm:w-auto px-6 py-3 rounded-full bg-white border border-outline-variant text-on-surface font-bold text-[15px] hover:bg-surface-container-low transition-colors text-center">
                        Jelajahi Sekarang
                    </a>
                </div>
            </div>

            <!-- Images Collage -->
            <div class="lg:w-1/2 w-full relative z-10 flex justify-center lg:justify-end">
                <div class="grid grid-cols-2 gap-3 sm:gap-4 w-full max-w-[400px]">
                    <!-- Col 1 -->
                    <div class="flex flex-col gap-3 sm:gap-4 pt-6 sm:pt-8">
                        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=400&auto=format&fit=crop" class="w-full aspect-[3/4] object-cover rounded-2xl sm:rounded-[24px] shadow-sm" alt="Wisata Tegal 1" />
                        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=400&auto=format&fit=crop" class="w-full aspect-square object-cover rounded-2xl sm:rounded-[24px] shadow-sm" alt="Wisata Tegal 2" />
                    </div>
                    <!-- Col 2 -->
                    <div class="flex flex-col gap-3 sm:gap-4 pb-6 sm:pb-8">
                        <img src="https://images.unsplash.com/photo-1433838552652-f9a46b332c40?q=80&w=400&auto=format&fit=crop" class="w-full aspect-square object-cover rounded-2xl sm:rounded-[24px] shadow-sm" alt="Wisata Tegal 3" />
                        <img src="https://images.unsplash.com/photo-1582662058693-e478546b7a97?q=80&w=400&auto=format&fit=crop" class="w-full aspect-[3/4] object-cover rounded-2xl sm:rounded-[24px] shadow-sm" alt="Wisata Tegal 4" />
                    </div>
                </div>
            </div>
            
        </div>
    </div>
  </section>

  {{-- 11. FOOTER --}}
  <footer class="bg-white border-t border-outline-variant/30 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10 mb-12">
        <div class="md:col-span-1">
            <a href="{{ url('/') }}" class="flex items-center gap-2 mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Jelajah Tegal" class="w-8 h-8 object-contain" />
                <span class="font-display font-extrabold text-lg">Jelajah Tegal</span>
            </a>
            <p class="text-sm text-on-surface-variant mb-6">Satu aplikasi pariwisata terpadu untuk mengeksplorasi seluruh pesona Kota dan Kabupaten Tegal.</p>
            <div class="flex gap-4">
                <a href="https://instagram.com/jelajahtegal" target="_blank" class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-primary hover:text-white transition-colors"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                <a href="https://facebook.com/jelajahtegal" target="_blank" class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-primary hover:text-white transition-colors"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                <a href="https://twitter.com/jelajahtegal" target="_blank" class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-primary hover:text-white transition-colors"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                <a href="https://wa.me/628123456789" target="_blank" class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-success hover:text-white transition-colors"><i data-lucide="phone" class="w-5 h-5"></i></a>
            </div>
        </div>
        <div>
            <h4 class="font-bold mb-4 uppercase text-sm tracking-wider">Jelajahi</h4>
            <ul class="space-y-3 text-sm text-on-surface-variant">
                <li><a href="#" class="hover:text-primary">Destinasi Wisata</a></li>
                <li><a href="#" class="hover:text-primary">Kuliner Khas</a></li>
                <li><a href="#" class="hover:text-primary">Event & Festival</a></li>
                <li><a href="#" class="hover:text-primary">Oleh-oleh</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-bold mb-4 uppercase text-sm tracking-wider">Layanan</h4>
            <ul class="space-y-3 text-sm text-on-surface-variant">
                <li><a href="#" class="hover:text-primary">AI Trip Planner</a></li>
                <li><a href="#" class="hover:text-primary">Sewa Kendaraan</a></li>
                <li><a href="#" class="hover:text-primary">Pesan Penginapan</a></li>
                <li><a href="#" class="hover:text-primary">Tour Guide</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-bold mb-4 uppercase text-sm tracking-wider">Mitra & Bantuan</h4>
            <ul class="space-y-3 text-sm text-on-surface-variant">
                <li><a href="#" class="hover:text-primary">Daftar Menjadi Mitra</a></li>
                <li><a href="#" class="hover:text-primary">Pusat Bantuan</a></li>
                <li><a href="#" class="hover:text-primary">Syarat & Ketentuan</a></li>
                <li><a href="#" class="hover:text-primary">Kebijakan Privasi</a></li>
            </ul>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-6 pt-8 border-t border-outline-variant/30 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-on-surface-variant">
      <p>© {{ date('Y') }} Jelajah Tegal. All rights reserved.</p>
      <p>Made with Developer in Tegal.</p>
    </div>
  </footer>

  <!-- Floating Actions -->
  <div class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 fade-up in-view" id="floating-actions">
      <a href="https://wa.me/628123456789" target="_blank" class="w-12 h-12 bg-[#25D366] text-white rounded-full shadow-lg hover:scale-110 transition-transform flex items-center justify-center" aria-label="WhatsApp Kami">
          <i data-lucide="message-circle" class="w-6 h-6 fill-white"></i>
      </a>
      <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="w-12 h-12 bg-white text-on-surface-variant border border-outline-variant/30 rounded-full shadow-lg hover:scale-110 hover:text-primary transition-all flex items-center justify-center opacity-0 pointer-events-none translate-y-4 duration-300" id="back-to-top" aria-label="Kembali ke atas">
          <i data-lucide="chevron-up" class="w-6 h-6"></i>
      </button>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        
        // Scroll Animation Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

        // Back to top button visibility
        const backToTop = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
            } else {
                backToTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
            }
        });
    });
</script>
@endsection