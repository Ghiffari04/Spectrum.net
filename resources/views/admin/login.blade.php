<!DOCTYPE html>
<html lang="id">

<head>
    <title>Admin Portal | SPECTRUM.NET</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #111827;
            font-family: 'Inter', sans-serif;
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(31, 41, 55, 0.7);
            /* Gray-800 with opacity */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(55, 65, 81, 0.5);
            /* Gray-700/50 */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-input {
            background-color: rgba(17, 24, 39, 0.8);
            /* Gray-900/80 */
            border: 1px solid rgba(55, 65, 81, 0.8);
            /* Gray-700 */
            color: #f3f4f6;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #10b981;
            /* Emerald-500 */
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
            background-color: rgba(17, 24, 39, 1);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen px-4 overflow-hidden relative">

    <!-- Decorative Map Background (Abstract) -->
    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
        <!-- Grid Pattern -->
        <div
            class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImEiIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTTAgNDBwNEBIMCJzdHJva2U9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiIGZpbGw9Im5vbmUiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjYSkiLz48L3N2Zz4=')] opacity-20">
        </div>

        <!-- Radial Spotlights -->
        <svg class="absolute w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs>
                <radialGradient id="gradCenter" cx="50%" cy="50%" r="50%" fx="50%" fy="50%">
                    <stop offset="0%" style="stop-color:rgb(16, 185, 129);stop-opacity:0.15" />
                    <stop offset="100%" style="stop-color:rgb(17, 24, 39);stop-opacity:0" />
                </radialGradient>
            </defs>
            <circle cx="50" cy="50" r="40" fill="url(#gradCenter)" />
        </svg>
    </div>

    <!-- Login Container -->
    <div class="w-full max-w-md glass-card p-10 rounded-2xl relative z-10 animate-[fadeIn_0.5s_ease-out]">

        <div class="text-center mb-10">
            <!-- Animated Logo Container -->
            <div
                class="inline-flex justify-center items-center mb-6 p-4 rounded-full bg-emerald-500/10 border border-emerald-500/20 shadow-[0_0_20px_rgba(16,185,129,0.2)]">
                <img src="{{ asset('img/NET.png') }}" alt="Spectrum Logo"
                    class="h-12 w-auto object-contain drop-shadow-lg">
            </div>

            <h1 class="text-3xl font-bold text-white tracking-tight">Admin Portal</h1>
            <p class="text-gray-400 text-sm mt-3 border-b border-gray-700/50 pb-4 inline-block px-10">
                Authorized Personnel Only
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-xl flex items-start gap-4 animate-pulse">
                <div class="p-1 bg-red-500/20 rounded-full shrink-0">
                    <svg class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m0-10v3m0-3h-4.2a2 2 0 00-2 2v7.7a2 2 0 002 2h4.5a2 2 0 002-2v-4a2 2 0 00-2-2h-3.4" />
                        <!-- Abstract icon -->
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="text-sm">
                    <h3 class="font-bold text-red-400">Access Denied</h3>
                    <p class="text-red-400/80 text-xs">{{ $errors->first('email') }}</p>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-5">
                <!-- Group Email -->
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Email
                        Address</label>
                    <div class="relative group">
                        <input type="email" name="email"
                            class="form-input w-full pl-11 pr-4 py-3.5 rounded-xl font-medium"
                            placeholder="admin@spectrum.net" required>
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within:text-emerald-400 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Group Password -->
                <div>
                    <label
                        class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative group">
                        <input type="password" name="password"
                            class="form-input w-full pl-11 pr-4 py-3.5 rounded-xl font-medium" placeholder="••••••••"
                            required>
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-500 group-focus-within:text-emerald-400 transition-colors"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit"
                class="w-full py-4 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold shadow-lg shadow-emerald-500/25 transform hover:-translate-y-0.5 transition-all duration-200 uppercase tracking-wider text-sm flex items-center justify-center gap-2">
                Sign In to Console
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('wifi.login') }}"
                class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-white transition-colors group">
                <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to User Login
            </a>
        </div>
    </div>

    <div class="fixed bottom-6 text-center w-full z-10 pointer-events-none">
        <p class="text-xs text-gray-700">© {{ date('Y') }} Spectrum Net. System v1.0</p>
    </div>

</body>

</html>