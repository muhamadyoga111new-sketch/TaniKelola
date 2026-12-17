<!DOCTYPE html>
<html lang="id" class="h-full bg-[#f7faf7]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login - TaniKelola (Sistem Modal & Penjualan Hasil Panen)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; font-feature-settings: "liga" 0, "calt" 0; }
        a, button { -webkit-tap-highlight-color: transparent; }
        @media (hover: none) {
            a:active, button:active { opacity: .7; }
        }

        /* Sembunyikan ikon mata bawaan browser (Edge/Chrome) pada field password,
           supaya hanya ikon mata kita sendiri yang tampil (tidak dobel). */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear { display: none; }
        input[type="password"]::-webkit-credentials-auto-fill-button { visibility: hidden; }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 sm:p-6 bg-[#f7faf7] text-[#1a2e22]">

    <div class="w-full max-w-md">
        <!-- Logo and Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center rounded-3xl bg-white border border-slate-200 shadow-sm mb-4 overflow-hidden" style="width: 96px; height: 96px;">
                <img src="{{ asset('images/logo.png') }}" alt="Logo TaniKelola" class="w-full h-full object-contain p-1.5">
            </div>

            <p class="text-sm text-[#14532d] font-semibold mt-1">Sistem Pengelolaan Modal & Transaksi Hasil Panen</p>
            <p class="text-xs text-slate-500 mt-0.5">Desa Bajuin, Tanah Laut</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white border border-slate-200 border-t-4 border-t-[#eab308] p-6 sm:p-8 rounded-2xl shadow-sm">
            <h2 class="text-lg font-extrabold text-[#14532d] mb-1">Masuk ke Sistem</h2>
            <p class="text-xs text-slate-500 mb-6">Gunakan akun Admin, Pengepul, atau Petani untuk melanjutkan.</p>

            @if(session('error'))
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-[#14532d]/10 border border-[#14532d]/20 text-[#14532d] text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="loginInput" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input type="text" name="login" id="loginInput" value="{{ old('login') }}" required autofocus autocomplete="username"
                            placeholder="Contoh: budi.santoso"
                            class="w-full pl-10 pr-4 py-3 bg-white border border-slate-400 rounded-xl text-base sm:text-sm text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#15803d] focus:border-[#15803d] transition">
                    </div>
                    @error('login')
                        <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="passwordInput" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Kata Sandi (Password)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input type="password" name="password" id="passwordInput" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full pl-10 pr-12 py-3 bg-white border border-slate-400 rounded-xl text-base sm:text-sm text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-[#15803d] focus:border-[#15803d] transition">
                        <button type="button" id="togglePassword" title="Tampilkan / Sembunyikan Kata Sandi"
                            class="absolute inset-y-0 right-0 w-11 flex items-center justify-center text-slate-500 hover:text-[#14532d] focus:outline-none transition">
                            <!-- Icon Eye (Tampilkan) -->
                            <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <!-- Icon Eye Off (Sembunyikan) -->
                            <svg id="eyeOffIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-600">
                    <label class="flex min-h-11 items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-5 h-5 rounded border-slate-400 text-[#14532d] focus:ring-[#15803d]">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#eab308] hover:bg-[#ca8a04] text-[#1a2e22] font-bold text-sm transition active:scale-[0.99]">
                    Masuk ke Sistem
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            &copy; {{ now()->year }} TaniKelola &bull; Muhammad Yoga &bull; TI Politeknik Negeri Tanah Laut
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeIcon.classList.toggle('hidden', isPassword);
                    eyeOffIcon.classList.toggle('hidden', !isPassword);
                });
            }
        });
    </script>
</body>
</html>
