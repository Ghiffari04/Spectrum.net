<!DOCTYPE html>
<html lang="id">

<head>
    <title>Voucher Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #111827;
            color: #f3f4f6;
            font-family: 'Inter', sans-serif;
        }

        .sidebar {
            background-color: #1f2937;
            border-right: 1px solid #374151;
        }

        .nav-link {
            color: #9ca3af;
            transition: 0.2s;
        }

        .nav-link:hover {
            background-color: #374151;
            color: white;
        }

        .nav-active {
            background-color: #059669;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.3);
        }

        .form-select {
            background-color: #111827;
            border: 1px solid #4b5563;
            color: white;
        }

        .form-select:focus {
            outline: none;
            border-color: #10b981;
        }
    </style>
</head>

<body class="flex h-screen">

    <div class="sidebar w-64 flex-shrink-0 flex flex-col p-6">

        <div class="flex items-center gap-3 mb-10 px-2 border-b border-gray-700 pb-6">

            <img src="{{ asset('img/NET.png') }}" alt="Spectrum Logo" class="h-10 w-auto object-contain">

            <h1 class="text-lg font-bold text-white tracking-wide">
                WifiManager
            </h1>

        </div>

        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link flex items-center gap-3 p-3 rounded-lg font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                Dashboard
            </a>

            <!-- Region Dropdown -->
            <div>
                <button onclick="toggleRegionMenu()"
                    class="nav-link w-full flex items-center justify-between gap-3 p-3 rounded-lg font-medium bg-transparent border-0 cursor-pointer text-left focus:outline-none">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        Region
                    </div>
                    <svg id="region-arrow" class="w-4 h-4 transition-transform duration-200" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="region-menu" class="hidden pl-11 pr-3 space-y-1 mt-1 mb-2">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link block p-2 text-sm rounded-lg">Lawen</a>
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link block p-2 text-sm rounded-lg">Kendilwesi</a>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link block p-2 text-sm rounded-lg">Lengsar</a>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link block p-2 text-sm rounded-lg">Jambu
                        Mangli</a>
                    <a href="{{ route('admin.dashboard') }}" class="nav-link block p-2 text-sm rounded-lg">Pagiranja</a>
                </div>
            </div>
            <a href="{{ route('admin.settings') }}"
                class="nav-link nav-active flex items-center gap-3 p-3 rounded-lg font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Vouchers & Settings
            </a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 p-3 text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-lg transition font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
                Logout Account
            </button>
        </form>
    </div>

    <div class="flex-1 p-10 flex flex-col items-center justify-center">

        @if(session('success'))
            <div
                class="w-full max-w-lg mb-8 p-6 bg-emerald-900/20 border border-emerald-500/30 rounded-2xl text-center shadow-lg">
                <div class="flex justify-center mb-4">
                    <div class="w-12 h-12 bg-emerald-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-white mb-1">Voucher Created</h3>
                <p class="text-gray-400 mb-4">The new access code is ready to use.</p>
                <div
                    class="bg-gray-900 p-4 rounded-xl border border-gray-700 font-mono text-2xl tracking-widest text-emerald-400 font-bold select-all">
                    {{ str_replace('Voucher berhasil dibuat: ', '', session('success')) }}
                </div>
            </div>
        @endif

        <div class="w-full max-w-lg">
            <h2 class="text-3xl font-bold text-white mb-2">Create Voucher</h2>
            <p class="text-gray-400 mb-8">Generate new internet access code for users.</p>

            <div class="bg-[#1f2937] border border-gray-700 p-8 rounded-2xl shadow-xl">
                <form action="{{ route('admin.vouchers') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-sm font-medium text-gray-300 block mb-2">Duration</label>
                        <select name="duration" class="form-select w-full p-3 rounded-xl">
                            <option value="1">1 Hour Access</option>
                            <option value="3">3 Hours Access</option>
                            <option value="5">5 Hours Access</option>
                            <option value="12">12 Hours Access</option>
                            <option value="24">24 Hours (Full Day)</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-300 block mb-2">Bandwidth Cap</label>
                        <select name="bandwidth" class="form-select w-full p-3 rounded-xl">
                            <option value="2Mbps">2 Mbps (Basic)</option>
                            <option value="5Mbps">5 Mbps (Standard)</option>
                            <option value="10Mbps">10 Mbps (High Speed)</option>
                            <option value="Unlimited">Unlimited Priority</option>
                        </select>
                    </div>

                    <button
                        class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold p-4 rounded-xl transition duration-200 mt-4 shadow-lg shadow-emerald-900/20">
                        Generate Code
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script>
        function toggleRegionMenu() {
            const menu = document.getElementById('region-menu');
            const arrow = document.getElementById('region-arrow');
            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }
    </script>
</body>

</html>