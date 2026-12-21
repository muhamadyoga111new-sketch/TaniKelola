<!DOCTYPE html>
<html lang="id" class="h-full bg-[#f7faf7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'TaniKelola') - Sistem Pengelolaan Modal & Panen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; font-feature-settings: "liga" 0, "calt" 0; }
        /* Umpan balik sentuh: tombol/link merespons saat ditekan di layar sentuh. */
        a, button { -webkit-tap-highlight-color: transparent; }
        @media (hover: none) {
            a:active, button:active { opacity: .7; }
        }
        /* Safe-area: menu bawah tidak mepet garis gesture HP layar penuh. */
        @media (max-width: 767px) {
            #mainScroll { padding-bottom: calc(6rem + env(safe-area-inset-bottom)); }
            #bottomNav { padding-bottom: env(safe-area-inset-bottom); }
            #mobileMorePanel { bottom: calc(84px + env(safe-area-inset-bottom)); }
            /* Petani tidak punya menu bawah: ruang bawah konten cukup lega saja. */
            #mainScroll.no-bottom-nav { padding-bottom: calc(1.5rem + env(safe-area-inset-bottom)); }
        }
        @media (min-width: 768px) {
            .md\:block, [class~="md:block"] { display: block !important; }
            .md\:flex, [class~="md:flex"] { display: flex !important; }
            .md\:hidden, [class~="md:hidden"] { display: none !important; }
            .md\:grid, [class~="md:grid"] { display: grid !important; }
        }
        /* Floating pill: mengecil saat scroll, melebar lagi saat di-hover. */
        #floatingPill { transition: all .3s ease; }
        #floatingPill .nav-label, #floatingPill .brand-text { transition: opacity .2s ease; }
        #floatingPill.pill-shrunk .nav-label, #floatingPill.pill-shrunk .brand-text { display: none; }
        #floatingPill.pill-shrunk { padding-left: .5rem; padding-right: .5rem; }
        #floatingPill.pill-shrunk:hover .nav-label, #floatingPill.pill-shrunk:hover .brand-text { display: inline; }
        #floatingPill.pill-shrunk:hover { padding-left: .75rem; padding-right: .75rem; }

        /* Sembunyikan ikon mata bawaan browser (Edge/Chrome) pada field password,
           supaya hanya ikon mata kita sendiri yang tampil (tidak dobel). */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear { display: none; }
        input[type="password"]::-webkit-credentials-auto-fill-button { visibility: hidden; }

        /* Dropdown custom (pengganti daftar pilihan bawaan browser yang bisa
           keluar layar). Select asli tetap sumber nilai form; JS yang
           menyembunyikannya, jadi tanpa JS select bawaan tetap tampil. */
        .dd-wrap { position: relative; }
        .dd-native {
            position: absolute; width: 1px; height: 1px; margin: -1px;
            padding: 0; overflow: hidden; clip: rect(0 0 0 0);
            white-space: nowrap; border: 0; opacity: 0; pointer-events: none;
        }
        .dd-btn {
            display: flex; align-items: center; justify-content: space-between;
            gap: .5rem; background: #fff; text-align: left; cursor: pointer;
        }
        .dd-btn .dd-teks { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .dd-btn .dd-panah { flex-shrink: 0; transition: transform .15s ease; color: #14532d; }
        .dd-btn[aria-expanded="true"] { border-color: #15803d; }
        .dd-btn[aria-expanded="true"] .dd-panah { transform: rotate(180deg); }
        .dd-btn:disabled { opacity: .55; cursor: not-allowed; }
        .dd-btn.dd-error { border-color: #be123c !important; }
        .dd-opt[aria-disabled="true"] { opacity: .45; cursor: not-allowed; }
        .dd-list {
            position: fixed; z-index: 80;
            max-height: 15rem; overflow-y: auto; margin: 0; padding: .25rem;
            list-style: none; background: #fff; border: 1px solid #15803d;
            border-radius: .75rem; box-shadow: 0 12px 28px rgba(20, 83, 45, .18);
            font-size: .875rem;
        }
        @media (min-width: 640px) { .dd-list { font-size: .75rem; } }
        .dd-list[hidden] { display: none; }
        .dd-opt {
            display: flex; align-items: center; justify-content: space-between;
            gap: .5rem; min-height: 44px; padding: .5rem .75rem;
            border-radius: .5rem; color: #1a2e22; cursor: pointer;
        }
        .dd-opt.dd-aktif { background: #eef6f0; }
        .dd-opt[aria-selected="true"] { background: #e3f0e7; font-weight: 700; color: #14532d; }
        .dd-opt .dd-centang { flex-shrink: 0; color: #15803d; visibility: hidden; }
        .dd-opt[aria-selected="true"] .dd-centang { visibility: visible; }
        @media (prefers-reduced-motion: reduce) {
            .dd-btn .dd-panah { transition: none; }
        }
    </style>
</head>
<body class="h-full antialiased text-slate-800 flex flex-col min-h-screen bg-[#f7faf7] overflow-x-hidden">

    {{-- Top bar sederhana, HP saja. Menu utama ada di bottom nav. --}}
    <header class="md:hidden bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between sticky top-0 z-40">
        <div class="flex items-center space-x-2">
            <div class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="font-extrabold text-base tracking-tight text-[#14532d]">TaniKelola</span>
                <span class="text-[10px] block text-slate-500 font-medium">Bajuin, Tanah Laut</span>
            </div>
        </div>
        <a href="{{ route('profile.show') }}" aria-label="Profil Saya" class="w-11 h-11 -my-1.5 flex items-center justify-center shrink-0">
            <span class="w-8 h-8 rounded-full bg-[#14532d] text-white flex items-center justify-center font-bold text-xs uppercase">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
        </a>
    </header>

    {{-- Floating pill, laptop saja. Melayang di tengah atas. --}}
    <nav id="floatingPill" class="hidden md:flex fixed top-4 left-1/2 -translate-x-1/2 z-50 max-w-[96vw] items-center gap-1 rounded-full bg-[#14532d] px-3 py-2 shadow-xl shadow-[#14532d]/30 border-b-4 border-[#eab308]">
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'pengepul' ? route('pengepul.dashboard') : route('petani.dashboard')) }}" class="flex items-center gap-2 pr-2 shrink-0">
            <span class="w-8 h-8 rounded-full bg-white flex items-center justify-center overflow-hidden shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
            </span>
            <span class="brand-text font-extrabold text-white text-sm whitespace-nowrap">TaniKelola</span>
        </a>
        <span class="w-px h-6 bg-white/20 shrink-0"></span>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('admin.users.*') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span class="nav-label">Akun</span>
            </a>
            <a href="{{ route('template_wa.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('template_wa.*') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('template_wa.*')) aria-current="page" @endif>
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <span class="nav-label">Template WA</span>
            </a>
        @elseif(auth()->user()->role === 'pengepul')
            <a href="{{ route('pengepul.dashboard') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('pengepul.dashboard') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('pengepul.dashboard')) aria-current="page" @endif>
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="nav-label">Dashboard</span>
            </a>
            <a href="{{ route('pengepul.transaksi.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('pengepul.transaksi.*') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('pengepul.transaksi.*')) aria-current="page" @endif>
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span class="nav-label">Panen</span>
            </a>
            <a href="{{ route('pengepul.modal.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('pengepul.modal.*') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('pengepul.modal.*')) aria-current="page" @endif>
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="nav-label">Modal</span>
            </a>
            <a href="{{ route('pengepul.pembayaran.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('pengepul.pembayaran.*') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('pengepul.pembayaran.*')) aria-current="page" @endif>
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span class="nav-label">Bayar</span>
            </a>
            <a href="{{ route('pengepul.petani.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('pengepul.petani.*') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('pengepul.petani.*')) aria-current="page" @endif>
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="nav-label">Petani</span>
            </a>
            <a href="{{ route('pengepul.laporan.index') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('pengepul.laporan.*') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}" @if(request()->routeIs('pengepul.laporan.*')) aria-current="page" @endif>
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span class="nav-label">Laporan</span>
            </a>
            <button type="button" id="pillMoreBtn" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap text-white/80 hover:bg-white/10 hover:text-white transition shrink-0">
                <span class="nav-label">Lainnya</span>
                <span aria-hidden="true">&#8226;&#8226;&#8226;</span>
            </button>
        @else
            <a href="{{ route('petani.dashboard') }}" class="flex items-center gap-1.5 px-3 py-2 rounded-full text-xs font-bold whitespace-nowrap transition {{ request()->routeIs('petani.dashboard') ? 'bg-[#eab308] text-[#14532d]' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="nav-label">Status Saya</span>
            </a>
        @endif

        @if(auth()->user()->role === 'pengepul')
            <a href="{{ route('pengepul.transaksi.create', ['dari' => request()->path()]) }}" class="ml-1 shrink-0 inline-flex items-center px-3 py-2 rounded-full bg-[#eab308] text-[#14532d] text-xs font-extrabold hover:bg-[#facc15] transition whitespace-nowrap">+ Catat Panen</a>
        @endif
        <a href="{{ route('profile.show') }}" title="Profil Saya" aria-label="Profil Saya" class="ml-1 shrink-0 w-11 h-11 -my-1.5 flex items-center justify-center"><span class="w-8 h-8 rounded-full bg-white text-[#14532d] flex items-center justify-center font-extrabold text-xs uppercase">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span></a>
    </nav>

    {{-- Panel "Lainnya" di bawah floating pill, laptop saja. --}}
    <div id="pillMorePanel" class="fixed top-[76px] left-1/2 -translate-x-1/2 z-50 w-72 rounded-lg bg-white border border-slate-200 shadow-xl p-2" style="display:none;">
        @if(auth()->user()->role === 'pengepul')
            <a href="{{ route('pengepul.komoditas.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-[#f7faf7]">Komoditas Sayur</a>
            <a href="{{ route('pengepul.wa_log.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-[#f7faf7]">WhatsApp Gateway</a>
        @endif
    </div>

    <!-- Main Content Area -->
    <main id="mainScroll" class="flex-1 flex flex-col min-w-0 overflow-y-auto pt-4 md:pt-28 pb-24 md:pb-0{{ auth()->user()->role === 'petani' ? ' no-bottom-nav' : '' }}">
        <!-- Top Banner Header -->
        <div class="px-4 sm:px-6 max-w-7xl mx-auto w-full @hasSection('back_button') sticky top-2 z-30 md:static shrink-0 @endif">
            <div class="bg-white border border-slate-200 rounded-lg px-4 sm:px-6 py-3 sm:py-4 flex items-center justify-between gap-2 @hasSection('back_button') shadow-sm @endif">
                @yield('back_button')
                <div class="min-w-0 flex-1">
                    <h2 class="text-base sm:text-xl font-bold text-slate-900 tracking-tight truncate">@yield('page_title', 'TaniKelola')</h2>
                    <p class="text-[10px] sm:text-xs text-slate-500 hidden sm:block truncate">@yield('page_subtitle', 'Sistem Informasi Pengelolaan Modal & Penjualan Hasil Panen')</p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-xs text-slate-500 hidden sm:inline">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Alert Notifications -->
        <div class="px-4 sm:px-6 max-w-7xl mx-auto w-full pt-4 sm:pt-6">
            @if(session('success'))
                <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start space-x-3">
                    <span class="text-xl">&#9989;</span>
                    <div class="text-sm font-medium pt-0.5">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 flex items-start space-x-3">
                    <span class="text-xl">&#9888;&#65039;</span>
                    <div class="text-sm font-medium pt-0.5">{{ session('error') }}</div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 p-4 rounded-lg bg-blue-50 border border-blue-200 text-blue-800 flex items-start space-x-3">
                    <span class="text-xl">&#8505;&#65039;</span>
                    <div class="text-sm font-medium pt-0.5">{{ session('info') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-900">
                    <div class="font-bold text-sm mb-1">Periksa kembali formulir Anda:</div>
                    <ul class="list-disc list-inside text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page Dynamic Body -->
        <div class="px-4 sm:px-6 max-w-7xl mx-auto w-full">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="mt-auto px-6 py-4 text-center text-xs text-slate-500 border-t border-slate-200">
            &copy; {{ date('Y') }} TaniKelola &bull; Muhammad Yoga &bull; TI Politeknik Negeri Tanah Laut
        </footer>
    </main>

    {{-- Bottom nav, HP saja. Petani tidak punya menu bawah: profil lewat avatar atas. --}}
    @if(auth()->user()->role !== 'petani')
    <nav id="bottomNav" class="md:hidden fixed bottom-0 left-0 right-0 w-full z-50 bg-white border-t border-slate-200">
        @if(auth()->user()->role === 'pengepul')
            <div class="grid grid-cols-5 w-full items-end pb-2 pt-1">
                <a href="{{ route('pengepul.dashboard') }}" class="flex flex-col items-center justify-center min-h-11 gap-0.5 text-[11px] font-bold {{ request()->routeIs('pengepul.dashboard') ? 'text-[#14532d]' : 'text-slate-500' }}" @if(request()->routeIs('pengepul.dashboard')) aria-current="page" @endif>
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </a>
                <a href="{{ route('pengepul.transaksi.index') }}" class="flex flex-col items-center justify-center min-h-11 gap-0.5 text-[11px] font-bold {{ request()->routeIs('pengepul.transaksi.*') ? 'text-[#14532d]' : 'text-slate-500' }}" @if(request()->routeIs('pengepul.transaksi.*')) aria-current="page" @endif>
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Panen
                </a>
                <a href="{{ route('pengepul.transaksi.create', ['dari' => request()->path()]) }}" class="flex flex-col items-center -mt-2">
                    <span class="w-12 h-12 rounded-full bg-[#eab308] text-[#14532d] border-4 border-white shadow-lg flex items-center justify-center text-2xl font-extrabold leading-none">+</span>
                    <span class="text-[11px] font-bold text-[#14532d] mt-0.5">Catat</span>
                </a>
                <a href="{{ route('pengepul.modal.index') }}" class="flex flex-col items-center justify-center min-h-11 gap-0.5 text-[11px] font-bold {{ request()->routeIs('pengepul.modal.*') ? 'text-[#14532d]' : 'text-slate-500' }}" @if(request()->routeIs('pengepul.modal.*')) aria-current="page" @endif>
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Modal
                </a>
                <button type="button" id="mobileMoreBtn" class="flex flex-col items-center justify-center min-h-11 gap-0.5 text-[11px] font-bold text-slate-500">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Lainnya
                </button>
            </div>
        @elseif(auth()->user()->role === 'admin')
            <div class="grid grid-cols-3 w-full items-end pb-2 pt-1">
                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center min-h-11 gap-0.5 text-[11px] font-bold text-[#14532d]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center justify-center min-h-11 gap-0.5 text-[11px] font-bold text-slate-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Akun
                </a>
                <a href="{{ route('template_wa.index') }}" class="flex flex-col items-center justify-center min-h-11 gap-0.5 text-[11px] font-bold {{ request()->routeIs('template_wa.*') ? 'text-[#14532d]' : 'text-slate-500' }}" @if(request()->routeIs('template_wa.*')) aria-current="page" @endif>
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Template WA
                </a>
            </div>
        @endif
    </nav>
    @endif

    {{-- Panel "Lainnya", HP saja, muncul di atas bottom nav. Hanya pengepul:
         isi panel admin/petani dulu duplikat menu bawah mereka. --}}
    @if(auth()->user()->role === 'pengepul')
    <div id="mobileMorePanel" class="md:hidden fixed bottom-[84px] left-4 right-4 z-50 rounded-lg bg-white border border-slate-200 shadow-xl p-2" style="display:none;">
            <a href="{{ route('pengepul.pembayaran.index') }}" class="flex px-3 py-2.5 rounded-md text-sm font-medium text-slate-700 hover:bg-[#f7faf7] min-h-11 items-center">Pembayaran Kewajiban</a>
            <a href="{{ route('pengepul.petani.index') }}" class="flex px-3 py-2.5 rounded-md text-sm font-medium text-slate-700 hover:bg-[#f7faf7] min-h-11 items-center">Data Petani Mitra</a>
            <a href="{{ route('pengepul.komoditas.index') }}" class="flex px-3 py-2.5 rounded-md text-sm font-medium text-slate-700 hover:bg-[#f7faf7] min-h-11 items-center">Komoditas Sayur</a>
            <a href="{{ route('pengepul.laporan.index') }}" class="flex px-3 py-2.5 rounded-md text-sm font-medium text-slate-700 hover:bg-[#f7faf7] min-h-11 items-center">Laporan &amp; Rekapitulasi</a>
            <a href="{{ route('pengepul.wa_log.index') }}" class="flex px-3 py-2.5 rounded-md text-sm font-medium text-slate-700 hover:bg-[#f7faf7] min-h-11 items-center">WhatsApp Gateway</a>
    </div>
    @endif

    {{-- Dialog konfirmasi hapus bawaan website, menggantikan konfirmasi bawaan browser.
         Dipakai form ber-atribut data-konfirmasi-judul/data-konfirmasi-pesan,
         tombol ber-atribut data-konfirmasi-target, dan window.konfirmasiHapus(). --}}
    <div id="dialogKonfirmasi" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
        <div id="dialogKonfirmasiLatar" class="absolute inset-0 bg-black/50"></div>
        <div role="alertdialog" aria-modal="true" aria-labelledby="dialogKonfirmasiJudul" aria-describedby="dialogKonfirmasiPesan" class="relative w-full max-w-sm rounded-lg border-t-4 border-[#eab308] bg-white p-5 shadow-xl">
            <h2 id="dialogKonfirmasiJudul" class="text-base font-extrabold text-[#1a2e22]"></h2>
            <p id="dialogKonfirmasiPesan" class="mt-2 text-sm leading-relaxed text-slate-600"></p>
            <div class="mt-5 grid grid-cols-2 gap-2">
                <button type="button" id="dialogKonfirmasiBatal" class="min-h-11 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-[#f7faf7]">Batal</button>
                <button type="button" id="dialogKonfirmasiHapus" class="min-h-11 rounded-lg bg-rose-700 px-4 py-2.5 text-sm font-extrabold text-white transition hover:bg-rose-800">Hapus</button>
            </div>
        </div>
    </div>

    <script>
        // Dialog konfirmasi hapus: mengembalikan Promise true bila pengguna
        // menekan tombol hapus, false bila batal (Batal, Escape, atau klik latar).
        (function () {
            const dialog = document.getElementById('dialogKonfirmasi');
            const latar = document.getElementById('dialogKonfirmasiLatar');
            const judulEl = document.getElementById('dialogKonfirmasiJudul');
            const pesanEl = document.getElementById('dialogKonfirmasiPesan');
            const tombolBatal = document.getElementById('dialogKonfirmasiBatal');
            const tombolHapus = document.getElementById('dialogKonfirmasiHapus');
            if (!dialog || !latar || !judulEl || !pesanEl || !tombolBatal || !tombolHapus) return;

            let selesai = null;
            let pemicu = null;
            let overflowBody = '';
            let overflowMain = '';

            function tutup(hasil) {
                dialog.classList.add('hidden');
                dialog.classList.remove('flex');
                document.body.style.overflow = overflowBody;
                const main = document.getElementById('mainScroll');
                if (main) main.style.overflow = overflowMain;
                document.removeEventListener('keydown', saatTombol);
                if (pemicu && document.contains(pemicu)) pemicu.focus();
                pemicu = null;
                if (selesai) {
                    const fn = selesai;
                    selesai = null;
                    fn(hasil);
                }
            }

            function saatTombol(e) {
                if (e.key === 'Escape') {
                    e.preventDefault();
                    tutup(false);
                } else if (e.key === 'Tab') {
                    // Fokus berputar di antara Batal dan Hapus selama dialog terbuka.
                    e.preventDefault();
                    const berikutnya = document.activeElement === tombolBatal ? tombolHapus : tombolBatal;
                    berikutnya.focus();
                }
            }

            window.konfirmasiHapus = function (pilihan) {
                pilihan = pilihan || {};
                judulEl.textContent = pilihan.judul || 'Hapus data ini?';
                pesanEl.textContent = pilihan.pesan || 'Data yang sudah dihapus tidak bisa dikembalikan.';
                tombolHapus.textContent = pilihan.teksHapus || 'Hapus';
                pemicu = document.activeElement;
                overflowBody = document.body.style.overflow;
                const main = document.getElementById('mainScroll');
                overflowMain = main ? main.style.overflow : '';
                document.body.style.overflow = 'hidden';
                if (main) main.style.overflow = 'hidden';
                dialog.classList.remove('hidden');
                dialog.classList.add('flex');
                document.addEventListener('keydown', saatTombol);
                tombolBatal.focus();
                return new Promise(function (resolve) { selesai = resolve; });
            };

            tombolBatal.addEventListener('click', function () { tutup(false); });
            tombolHapus.addEventListener('click', function () { tutup(true); });
            latar.addEventListener('click', function () { tutup(false); });

            // Form hapus ber-atribut data-konfirmasi-*: cegat submit, tampilkan
            // dialog, lanjutkan submit form yang sama bila disetujui.
            document.querySelectorAll('form[data-konfirmasi-judul]').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (form.dataset.konfirmasiDisetujui === '1') return;
                    e.preventDefault();
                    window.konfirmasiHapus({
                        judul: form.dataset.konfirmasiJudul,
                        pesan: form.dataset.konfirmasiPesan,
                        teksHapus: form.dataset.konfirmasiTeks
                    }).then(function (ok) {
                        if (!ok) return;
                        form.dataset.konfirmasiDisetujui = '1';
                        form.submit();
                    });
                });
            });

            // Tombol pemicu form hapus terpisah, mis. Hapus Petani di edit petani.
            document.querySelectorAll('[data-konfirmasi-target]').forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    const form = document.getElementById(tombol.dataset.konfirmasiTarget);
                    if (!form) return;
                    window.konfirmasiHapus({
                        judul: tombol.dataset.konfirmasiJudul,
                        pesan: tombol.dataset.konfirmasiPesan,
                        teksHapus: tombol.dataset.konfirmasiTeks
                    }).then(function (ok) {
                        if (ok) form.submit();
                    });
                });
            });
        })();
    </script>

    <script>
        // Floating pill mengecil saat konten di-scroll, melebar lagi saat di-hover (CSS).
        const mainScroll = document.getElementById('mainScroll');
        const pill = document.getElementById('floatingPill');
        if (mainScroll && pill) {
            mainScroll.addEventListener('scroll', () => {
                pill.classList.toggle('pill-shrunk', mainScroll.scrollTop > 60);
            });
            // Kalau halaman di-scroll lewat window (bukan main), cek juga.
            window.addEventListener('scroll', () => {
                pill.classList.toggle('pill-shrunk', window.scrollY > 60);
            });
        }
        // Panel "Lainnya" di floating pill.
        const pillMoreBtn = document.getElementById('pillMoreBtn');
        const pillMorePanel = document.getElementById('pillMorePanel');
        if (pillMoreBtn && pillMorePanel) {
            pillMoreBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                pillMorePanel.style.display = pillMorePanel.style.display === 'none' ? 'block' : 'none';
            });
            document.addEventListener('click', (e) => {
                if (!pillMorePanel.contains(e.target)) pillMorePanel.style.display = 'none';
            });
        }
        // Panel "Lainnya" di bottom nav HP.
        const mobileMoreBtn = document.getElementById('mobileMoreBtn');
        const mobileMorePanel = document.getElementById('mobileMorePanel');
        if (mobileMoreBtn && mobileMorePanel) {
            mobileMoreBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                mobileMorePanel.style.display = mobileMorePanel.style.display === 'none' ? 'block' : 'none';
            });
            document.addEventListener('click', (e) => {
                if (!mobileMorePanel.contains(e.target)) mobileMorePanel.style.display = 'none';
            });
        }
    </script>

    <script>
        // Dropdown custom generik: aktif untuk select bertanda data-dropdown-custom.
        // Select asli tetap sumber nilai form (disembunyikan visual oleh JS ini,
        // jadi tanpa JS select bawaan browser tetap tampil dan berfungsi).
        // Memilih pilihan mengubah nilai select asli lalu memicu event change,
        // sehingga onchange yang sudah ada (auto-submit filter, info petani,
        // harga komoditas) tetap jalan. Select yang ditambah belakangan
        // (baris komoditas panen) ikut diaktifkan lewat MutationObserver.
        (function () {
            var terbuka = null; // hanya satu dropdown terbuka pada satu waktu

            function tutup(dd, fokusKembali) {
                if (!dd || !dd.terbuka) return;
                dd.terbuka = false;
                dd.list.hidden = true;
                dd.btn.setAttribute('aria-expanded', 'false');
                dd.btn.removeAttribute('aria-activedescendant');
                if (terbuka === dd) terbuka = null;
                if (fokusKembali) dd.btn.focus();
            }

            function initDropdown(select) {
                if (select.dataset.ddInit) return;
                select.dataset.ddInit = '1';

                var wrap = document.createElement('div');
                // Lebar/flex wrapper mengikuti kelas lebar select aslinya,
                // supaya filter sm:w-auto dan flex-1 tetap sama posisinya.
                var kelasLebar = select.className.split(/\s+/).filter(function (k) {
                    return /^(sm:|md:|lg:)?(w-|flex-1|flex-none|min-w-)/.test(k);
                });
                wrap.className = 'dd-wrap ' + kelasLebar.join(' ');
                select.parentNode.insertBefore(wrap, select);
                wrap.appendChild(select);
                select.classList.add('dd-native');
                select.setAttribute('aria-hidden', 'true');
                select.tabIndex = -1;

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = select.className.replace('dd-native', '').trim() + ' dd-btn';
                btn.setAttribute('aria-haspopup', 'listbox');
                btn.setAttribute('aria-expanded', 'false');
                if (select.getAttribute('aria-label')) {
                    btn.setAttribute('aria-label', select.getAttribute('aria-label'));
                }
                var label = select.id ? document.querySelector('label[for="' + select.id + '"]') : null;
                if (label) {
                    if (!label.id) label.id = select.id + '-label';
                    btn.setAttribute('aria-labelledby', label.id);
                    label.addEventListener('click', function (e) { e.preventDefault(); btn.focus(); });
                }

                var teks = document.createElement('span');
                teks.className = 'dd-teks';
                var panah = document.createElement('span');
                panah.className = 'dd-panah';
                panah.setAttribute('aria-hidden', 'true');
                panah.innerHTML = '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>';
                btn.appendChild(teks);
                btn.appendChild(panah);

                var list = document.createElement('ul');
                list.className = 'dd-list';
                list.setAttribute('role', 'listbox');
                list.hidden = true;
                if (label) list.setAttribute('aria-labelledby', label.id);

                var dd = { select: select, wrap: wrap, btn: btn, list: list, terbuka: false, aktif: -1, opsi: [] };

                Array.prototype.forEach.call(select.options, function (opt, i) {
                    var li = document.createElement('li');
                    li.className = 'dd-opt';
                    li.id = (select.id || select.name || 'dropdown') + '-opsi-' + i;
                    li.setAttribute('role', 'option');
                    li.setAttribute('aria-selected', opt.selected ? 'true' : 'false');
                    if (opt.disabled) li.setAttribute('aria-disabled', 'true');
                    var nama = document.createElement('span');
                    nama.textContent = opt.textContent.trim();
                    var centang = document.createElement('span');
                    centang.className = 'dd-centang';
                    centang.setAttribute('aria-hidden', 'true');
                    centang.innerHTML = '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';
                    li.appendChild(nama);
                    li.appendChild(centang);
                    li.addEventListener('click', function () { pilih(i); });
                    li.addEventListener('mousemove', function () { tandai(i); });
                    list.appendChild(li);
                    dd.opsi.push(li);
                });

                function segarkanTeks() {
                    var terpilih = select.options[select.selectedIndex];
                    teks.textContent = terpilih ? terpilih.textContent.trim() : '';
                    dd.opsi.forEach(function (li, i) {
                        li.setAttribute('aria-selected', i === select.selectedIndex ? 'true' : 'false');
                    });
                    btn.disabled = select.disabled;
                }

                function tandai(i) {
                    if (i < 0 || i >= dd.opsi.length) return;
                    dd.aktif = i;
                    dd.opsi.forEach(function (li, j) { li.classList.toggle('dd-aktif', j === i); });
                    btn.setAttribute('aria-activedescendant', dd.opsi[i].id);
                    dd.opsi[i].scrollIntoView({ block: 'nearest' });
                }

                function aturPosisi() {
                    // Daftar diposisikan fixed mengikuti tombol, supaya tidak
                    // terpotong wadah overflow (tabel baris komoditas) dan
                    // lebarnya persis selebar tombol.
                    var r = btn.getBoundingClientRect();
                    list.style.left = r.left + 'px';
                    list.style.width = r.width + 'px';
                    list.style.fontSize = window.getComputedStyle(select).fontSize;
                    var ruangBawah = window.innerHeight - r.bottom - 8;
                    var ruangAtas = r.top - 8;
                    if (ruangBawah < 180 && ruangAtas > ruangBawah) {
                        list.style.top = 'auto';
                        list.style.bottom = (window.innerHeight - r.top + 4) + 'px';
                        list.style.maxHeight = Math.min(240, ruangAtas) + 'px';
                    } else {
                        list.style.bottom = 'auto';
                        list.style.top = (r.bottom + 4) + 'px';
                        list.style.maxHeight = Math.min(240, ruangBawah) + 'px';
                    }
                }

                function buka() {
                    if (select.disabled) return;
                    if (terbuka && terbuka !== dd) tutup(terbuka, false);
                    dd.terbuka = true;
                    terbuka = dd;
                    list.hidden = false;
                    aturPosisi();
                    btn.setAttribute('aria-expanded', 'true');
                    tandai(Math.max(select.selectedIndex, 0));
                }

                function pilih(i) {
                    if (select.options[i] && select.options[i].disabled) return;
                    var berubah = select.selectedIndex !== i;
                    select.selectedIndex = i;
                    btn.classList.remove('dd-error');
                    segarkanTeks();
                    tutup(dd, true);
                    if (berubah) select.dispatchEvent(new Event('change', { bubbles: true }));
                }

                function geser(arah) {
                    var i = dd.aktif;
                    do { i += arah; } while (i >= 0 && i < dd.opsi.length && select.options[i].disabled);
                    if (i >= 0 && i < dd.opsi.length) tandai(i);
                }

                btn.addEventListener('click', function () {
                    if (dd.terbuka) { tutup(dd, false); } else { buka(); }
                });

                btn.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        if (!dd.terbuka) { buka(); } else { geser(e.key === 'ArrowDown' ? 1 : -1); }
                    } else if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        if (!dd.terbuka) { buka(); } else if (dd.aktif >= 0) { pilih(dd.aktif); }
                    } else if (e.key === 'Escape') {
                        if (dd.terbuka) { e.preventDefault(); tutup(dd, true); }
                    } else if (e.key === 'Tab') {
                        tutup(dd, false);
                    } else if (e.key === 'Home' && dd.terbuka) {
                        e.preventDefault(); tandai(0);
                    } else if (e.key === 'End' && dd.terbuka) {
                        e.preventDefault(); tandai(dd.opsi.length - 1);
                    } else if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
                        // Ketik huruf awal: lompat ke pilihan berikutnya yang cocok.
                        var huruf = e.key.toLowerCase();
                        for (var n = 1; n <= dd.opsi.length; n++) {
                            var i = ((dd.terbuka ? dd.aktif : select.selectedIndex) + n) % dd.opsi.length;
                            if (!select.options[i].disabled &&
                                select.options[i].textContent.trim().toLowerCase().indexOf(huruf) === 0) {
                                if (!dd.terbuka) buka();
                                tandai(i);
                                break;
                            }
                        }
                    }
                });

                select.addEventListener('change', segarkanTeks);
                // Select required yang kosong: arahkan ke tombol custom dan
                // buka daftarnya, bukan gelembung validasi di select tersembunyi.
                select.addEventListener('invalid', function (e) {
                    e.preventDefault();
                    btn.classList.add('dd-error');
                    btn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    btn.focus({ preventScroll: true });
                    buka();
                });
                segarkanTeks();
                wrap.appendChild(btn);
                wrap.appendChild(list);
            }

            document.querySelectorAll('select[data-dropdown-custom]').forEach(initDropdown);

            // Baris dinamis (komoditas panen): select baru ikut diaktifkan,
            // daftar yang barisnya dihapus tidak menyisakan yang terbuka.
            new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (node) {
                        if (node.nodeType !== 1) return;
                        if (node.matches && node.matches('select[data-dropdown-custom]')) initDropdown(node);
                        if (node.querySelectorAll) {
                            node.querySelectorAll('select[data-dropdown-custom]').forEach(initDropdown);
                        }
                    });
                });
                if (terbuka && !document.contains(terbuka.wrap)) tutup(terbuka, false);
            }).observe(document.body, { childList: true, subtree: true });

            document.addEventListener('pointerdown', function (e) {
                if (terbuka && !terbuka.wrap.contains(e.target)) tutup(terbuka, false);
            });
            // Daftar fixed: tutup saat halaman di-scroll/di-resize supaya
            // tidak melayang lepas dari tombolnya (scroll di dalam daftar aman).
            window.addEventListener('scroll', function (e) {
                if (terbuka && e.target !== terbuka.list) tutup(terbuka, false);
            }, true);
            window.addEventListener('resize', function () {
                if (terbuka) tutup(terbuka, false);
            });
        })();
    </script>
    @stack('scripts')
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var fieldName = @json(array_key_first($errors->getMessages()));
                var parts = fieldName.split('.');
                var inputName = parts[0] + parts.slice(1).map(function (part) {
                    return '[' + part + ']';
                }).join('');
                var field = document.querySelector('[name="' + inputName + '"]');
                if (field && field.type === 'hidden') {
                    var container = field.closest('div');
                    var visible = container ? container.querySelector('input:not([type="hidden"]), select, textarea') : null;
                    if (visible) field = visible;
                }
                if (field) {
                    // Select yang diganti dropdown custom: fokus ke tombolnya.
                    var wrapDd = field.closest ? field.closest('.dd-wrap') : null;
                    var target = wrapDd ? wrapDd.querySelector('.dd-btn') : field;
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    target.focus({ preventScroll: true });
                }
            });
        </script>
    @endif
</body>
</html>
