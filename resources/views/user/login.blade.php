@extends('layout_wifi')

@section('content')

    <!-- Navbar -->
    <nav class="absolute top-0 left-0 w-full z-50 px-6 py-6 md:px-12 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/NET.png') }}" alt="Spectrum Logo"
                class="h-10 w-auto object-contain drop-shadow-[0_0_15px_rgba(16,185,129,0.5)]">
            <span class="text-xl font-bold tracking-widest text-white hidden sm:block">SPECTRUM<span
                    class="text-emerald-500">.NET</span></span>
        </div>

        <!-- Admin Link -->
        <a href="{{ route('login') }}"
            class="group flex items-center gap-2 text-sm text-gray-400 hover:text-emerald-400 transition-colors duration-300">
            <span class="font-medium tracking-wide group-hover:underline decoration-emerald-500/50 underline-offset-4">Admin
                Access</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
        </a>
    </nav>

    <!-- Main Container -->
    <div class="min-h-screen relative overflow-hidden flex flex-col md:flex-row">

        <!-- Decorative Map Background (Abstract) -->
        <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <radialGradient id="grad1" cx="50%" cy="50%" r="50%" fx="50%" fy="50%">
                        <stop offset="0%" style="stop-color:rgb(16, 185, 129);stop-opacity:0.2" />
                        <stop offset="100%" style="stop-color:rgb(17, 24, 39);stop-opacity:0" />
                    </radialGradient>
                </defs>
                <circle cx="20" cy="80" r="40" fill="url(#grad1)" />
                <circle cx="80" cy="20" r="30" fill="url(#grad1)" />
            </svg>
            <!-- Grid Pattern -->
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImEiIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTTAgNDBwNEBIMCJzdHJva2U9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiIGZpbGw9Im5vbmUiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjYSkiLz48L3N2Zz4=')] opacity-20">
            </div>
        </div>

        <!-- Left Section: Hero Content -->
        <div class="relative z-10 w-full md:w-1/2 flex flex-col justify-center px-8 md:px-20 pt-24 md:pt-0">

            <div class="space-y-6 max-w-lg">
                <!-- Decorative Dots -->
                <div class="flex gap-2 mb-4">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500/50"></span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500/20"></span>
                </div>

                <h1 class="text-4xl md:text-6xl font-bold text-white leading-tight">
                    High Speed <br>
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">Connection</span>
                    <br> For Everyone.
                </h1>

                <p class="text-gray-400 text-lg leading-relaxed border-l-4 border-emerald-500/30 pl-4">
                    Nikmati akses internet cepat dan stabil di seluruh <span class="text-emerald-400 font-semibold">Desa
                        Lawen</span>. Cukup masukkan kode voucher Anda dan mulai berselancar.
                </p>

                <!-- Connection Guide -->
                <div class="space-y-4 pt-6">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-widest pl-1">Panduan Koneksi</p>
                    <div class="grid gap-3">
                        <div
                            class="flex items-center gap-4 bg-gray-800/40 p-3 rounded-lg border border-gray-700/50 hover:border-emerald-500/30 transition-colors">
                            <div
                                class="w-8 h-8 rounded-full bg-emerald-900/50 flex items-center justify-center text-emerald-400 font-bold text-sm shrink-0">
                                1</div>
                            <div class="text-sm">
                                <span class="text-gray-300 font-medium block">Dapatkan Voucher</span>
                                <span class="text-gray-500 text-xs">Beli di admin SPECTRUM.NET.</span>
                            </div>
                        </div>
                        <div
                            class="flex items-center gap-4 bg-gray-800/40 p-3 rounded-lg border border-gray-700/50 hover:border-emerald-500/30 transition-colors">
                            <div
                                class="w-8 h-8 rounded-full bg-emerald-900/50 flex items-center justify-center text-emerald-400 font-bold text-sm shrink-0">
                                2</div>
                            <div class="text-sm">
                                <span class="text-gray-300 font-medium block">Isi Data Login</span>
                                <span class="text-gray-500 text-xs">Masukkan Nama, Region & Kode Voucher.</span>
                            </div>
                        </div>
                        <div
                            class="flex items-center gap-4 bg-gray-800/40 p-3 rounded-lg border border-gray-700/50 hover:border-emerald-500/30 transition-colors">
                            <div
                                class="w-8 h-8 rounded-full bg-emerald-900/50 flex items-center justify-center text-emerald-400 font-bold text-sm shrink-0">
                                3</div>
                            <div class="text-sm">
                                <span class="text-gray-300 font-medium block">Mulai Internetan</span>
                                <span class="text-gray-500 text-xs">Klik Connect dan nikmati akses cepat.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <div class="flex -space-x-4">
                        <div
                            class="w-10 h-10 rounded-full border-2 border-gray-900 bg-gray-700 flex items-center justify-center text-xs text-gray-300">
                            U1</div>
                        <div
                            class="w-10 h-10 rounded-full border-2 border-gray-900 bg-gray-600 flex items-center justify-center text-xs text-gray-300">
                            U2</div>
                        <div
                            class="w-10 h-10 rounded-full border-2 border-gray-900 bg-gray-500 flex items-center justify-center text-xs text-gray-300">
                            U3</div>
                    </div>
                    <div class="text-sm text-gray-400">
                        <span class="text-emerald-400 font-bold">1,000+</span> Warga Terhubung
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Section: Login Form -->
        <div
            class="relative z-10 w-full md:w-1/2 flex items-center justify-center p-6 md:p-12 bg-gray-900/40 backdrop-blur-sm border-l border-gray-800/50">

            <div class="w-full max-w-md space-y-8">

                <div class="text-center md:text-left">
                    <h2 class="text-2xl font-bold text-white">Login to Network</h2>
                    <p class="text-gray-500 text-sm mt-1">Please enter your details to continue</p>
                </div>

                <!-- Error Alert -->
                @if(session('error'))
                    <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-xl flex items-center gap-3 animate-pulse">
                        <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-red-400 text-sm font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('process.login') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="space-y-4">

                        <!-- Username -->
                        <div class="group">
                            <label
                                class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 group-focus-within:text-emerald-400 transition-colors">Username</label>
                            <div class="relative">
                                <input type="text" name="username"
                                    class="form-input w-full px-4 py-3.5 pl-11 rounded-xl bg-gray-800/50 focus:bg-gray-800 border-gray-700 focus:border-emerald-500 transition-all shadow-lg"
                                    placeholder="Identity..." required>
                                <svg class="w-5 h-5 absolute left-3.5 top-3.5 text-gray-500 group-focus-within:text-emerald-400 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Region -->
                        <div class="group">
                            <label
                                class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 group-focus-within:text-emerald-400 transition-colors">Region</label>
                            <div class="relative">
                                <select name="region"
                                    class="form-input w-full px-4 py-3.5 pl-11 rounded-xl bg-gray-800/50 focus:bg-gray-800 border-gray-700 focus:border-emerald-500 transition-all appearance-none text-gray-300 shadow-lg"
                                    required>
                                    <option value="" disabled selected>Select Dusun...</option>
                                    <option value="Dusun Lawen">Dusun LAWEN</option>
                                    <option value="Dusun Kendilwesi">Dusun KENDILWESI</option>
                                    <option value="Dusun Lengsar">Dusun LENGSAR</option>
                                    <option value="Dusun Jambu Mangli">Dusun JAMBU MANGLI</option>
                                    <option value="Dusun Pagiranja">Dusun PAGIRANJA</option>
                                </select>
                                <svg class="w-5 h-5 absolute left-3.5 top-3.5 text-gray-500 group-focus-within:text-emerald-400 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Voucher -->
                        <div class="group">
                            <label
                                class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 group-focus-within:text-emerald-400 transition-colors">Voucher
                                Code</label>
                            <div class="relative">
                                <input type="text" name="code"
                                    class="form-input w-full px-4 py-3.5 pl-11 rounded-xl bg-gray-800/50 focus:bg-gray-800 border-gray-700 focus:border-emerald-500 font-mono tracking-widest transition-all shadow-lg"
                                    placeholder="XXXX-XXXX" required>
                                <svg class="w-5 h-5 absolute left-3.5 top-3.5 text-gray-500 group-focus-within:text-emerald-400 transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                    </path>
                                </svg>
                            </div>
                        </div>

                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full py-4 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold shadow-lg shadow-emerald-500/25 transform hover:-translate-y-0.5 transition-all duration-200 uppercase tracking-wider text-sm flex items-center justify-center gap-2 group">
                            <span>Connect Now</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4 4H3"></path>
                            </svg>
                        </button>
                        <p class="text-center text-gray-600 text-xs mt-6">
                            By connecting, you agree to our <a href="#" class="text-gray-400 hover:text-emerald-400">Terms
                                of Service</a>
                        </p>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection