<!DOCTYPE html>
<html lang="id">

<head>
    <title>Dashboard Overview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet Resources -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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

        .card {
            background-color: #1f2937;
            border: 1px solid #374151;
            border-radius: 12px;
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

        /* Marker Styles */
        .custom-ap-icon {
            background: none !important;
            border: none !important;
        }

        .ap-signal-pulse {
            position: relative;
            width: 40px;
            height: 40px;
            background: rgba(239, 68, 68, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ap-signal-pulse::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border: 2px solid #ef4444;
            border-radius: 50%;
            animation: pulse-ap 2s infinite;
        }

        @keyframes pulse-ap {
            0% {
                transform: scale(0.5);
                opacity: 1;
            }

            100% {
                transform: scale(2.0);
                opacity: 0;
            }
        }

        .user-marker {
            width: 16px;
            height: 16px;
            border: 2px solid white;
            border-radius: 50%;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }

        .user-green {
            background: #10b981;
            box-shadow: 0 0 15px #10b981;
        }

        .user-yellow {
            background: #f59e0b;
            box-shadow: 0 0 15px #f59e0b;
        }

        .user-red {
            background: #ef4444;
            box-shadow: 0 0 15px #ef4444;
        }

        .leaflet-tile-pane {
            filter: brightness(0.6) invert(1) contrast(3) hue-rotate(200deg) saturate(0.3) brightness(0.7);
        }

        /* Smooth transition for highlighting */
        .leaflet-interactive {
            transition: fill-opacity 0.4s ease, opacity 0.4s ease;
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden">

    <div class="sidebar w-64 flex-shrink-0 flex flex-col p-6">
        <div class="flex items-center gap-3 mb-10 px-2 border-b border-gray-700 pb-6">
            <img src="{{ asset('img/NET.png') }}" alt="Spectrum Logo" class="h-10 w-auto object-contain">
            <h1 class="text-lg font-bold text-white tracking-wide">WifiManager</h1>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link nav-active flex items-center gap-3 p-3 rounded-lg font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                Dashboard
            </a>

            <div>
                <button onclick="toggleRegionMenu()"
                    class="nav-link w-full flex items-center justify-between gap-3 p-3 rounded-lg font-medium bg-transparent border-0 cursor-pointer text-left focus:outline-none">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        Dusun Areas
                    </div>
                    <svg id="region-arrow" class="w-4 h-4 transition-transform duration-200" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="region-menu" class="hidden pl-11 pr-3 space-y-1 mt-1 mb-2">
                    <button onclick="highlightMapRegion('Dusun Lawen')"
                        class="nav-link w-full text-left p-2 text-sm rounded-lg hover:bg-gray-700 transition-colors">Lawen</button>
                    <button onclick="highlightMapRegion('Dusun Kendilwesi')"
                        class="nav-link w-full text-left p-2 text-sm rounded-lg hover:bg-gray-700 transition-colors">Kendilwesi</button>
                    <button onclick="highlightMapRegion('Dusun Lengsar')"
                        class="nav-link w-full text-left p-2 text-sm rounded-lg hover:bg-gray-700 transition-colors">Lengsar</button>
                    <button onclick="highlightMapRegion('Dusun Jambu Mangli')"
                        class="nav-link w-full text-left p-2 text-sm rounded-lg hover:bg-gray-700 transition-colors">Jambu
                        Mangli</button>
                    <button onclick="highlightMapRegion('Dusun Pagiranja')"
                        class="nav-link w-full text-left p-2 text-sm rounded-lg hover:bg-gray-700 transition-colors">Pagiranja</button>
                    <button onclick="resetMapRegion()"
                        class="nav-link w-full text-left p-2 text-xs text-emerald-400 mt-2 hover:bg-emerald-900/20 rounded-lg">Reset
                        View</button>
                </div>
            </div>
            <a href="{{ route('admin.settings') }}" class="nav-link flex items-center gap-3 p-3 rounded-lg font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Vouchers & Settings
            </a>
            <a href="{{ route('admin.simulator') }}"
                class="nav-link flex items-center gap-3 p-3 rounded-lg font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z">
                    </path>
                </svg>
                🎮 Network Simulator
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

    <div class="flex-1 p-10 overflow-y-auto">
        <header class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-bold text-white">Network Overview</h2>
                <p class="text-gray-400 text-sm">Real-time monitoring system (OpenStreetMap)</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                <span class="text-emerald-500 text-sm font-medium">System Online</span>
            </div>
        </header>

        {{-- Success/Error Notifications --}}
        @if(session('success'))
            <div id="success-alert"
                class="mb-6 p-4 bg-emerald-900/30 border border-emerald-500/50 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-emerald-400 font-medium">{{ session('success') }}</span>
                <button onclick="document.getElementById('success-alert').remove()"
                    class="ml-auto text-emerald-500 hover:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div id="error-alert"
                class="mb-6 p-4 bg-red-900/30 border border-red-500/50 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-red-400 font-medium">{{ session('error') }}</span>
                <button onclick="document.getElementById('error-alert').remove()"
                    class="ml-auto text-red-500 hover:text-red-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Map Section -->
        <div class="card p-6 mb-8 relative">
            <h3 class="font-bold text-white mb-4">Residential Pointing & Focus Highlight</h3>
            <div class="relative w-full h-[550px] rounded-xl overflow-hidden bg-gray-900 border border-gray-700">
                <div id="map" class="w-full h-full z-10"></div>
                <!-- Dynamic Overlay Label -->
                <div id="region-label"
                    class="absolute top-4 left-4 bg-gray-900/80 backdrop-blur-md text-white px-4 py-2 rounded-lg border border-emerald-500/50 shadow-2xl z-[1000] opacity-0 transition-opacity duration-300 pointer-events-none">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                        <span id="label-text" class="font-bold tracking-wide">Highlighting Area</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card p-6">
                <div class="text-gray-400 text-sm font-medium mb-1">Total Traffic</div>
                <div class="text-3xl font-bold text-white">{{ $totalTraffic }} <span
                        class="text-lg text-emerald-500">MB</span></div>
            </div>
            <div class="card p-6">
                <div class="text-gray-400 text-sm font-medium mb-1">Active Users</div>
                <div class="text-3xl font-bold text-white">{{ $totalUserLogin }} <span
                        class="text-lg text-gray-500">Device</span></div>
            </div>
            <div class="card p-6">
                <div class="text-gray-400 text-sm font-medium mb-1">Avg. Duration</div>
                <div class="text-3xl font-bold text-white">{{ $averageDuration }} <span
                        class="text-lg text-gray-500">Hours</span></div>
            </div>
        </div>

        <!-- Region Stats -->
        <h3 class="font-bold text-white mb-4">Users per Dusun</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="card p-4 border-l-4 border-emerald-500">
                <div class="text-gray-400 text-[10px] font-medium mb-1 uppercase tracking-wider">Lawen</div>
                <div class="text-2xl font-bold text-white">{{ $regionStats['Dusun Lawen'] ?? 0 }}</div>
            </div>
            <div class="card p-4 border-l-4 border-blue-500">
                <div class="text-gray-400 text-[10px] font-medium mb-1 uppercase tracking-wider">Kendilwesi</div>
                <div class="text-2xl font-bold text-white">{{ $regionStats['Dusun Kendilwesi'] ?? 0 }}</div>
            </div>
            <div class="card p-4 border-l-4 border-purple-500">
                <div class="text-gray-400 text-[10px] font-medium mb-1 uppercase tracking-wider">Lengsar</div>
                <div class="text-2xl font-bold text-white">{{ $regionStats['Dusun Lengsar'] ?? 0 }}</div>
            </div>
            <div class="card p-4 border-l-4 border-orange-500">
                <div class="text-gray-400 text-[10px] font-medium mb-1 uppercase tracking-wider">Jambu Mangli</div>
                <div class="text-2xl font-bold text-white">{{ $regionStats['Dusun Jambu Mangli'] ?? 0 }}</div>
            </div>
            <div class="card p-4 border-l-4 border-pink-500">
                <div class="text-gray-400 text-[10px] font-medium mb-1 uppercase tracking-wider">Pagiranja</div>
                <div class="text-2xl font-bold text-white">{{ $regionStats['Dusun Pagiranja'] ?? 0 }}</div>
            </div>
        </div>

        <div class="card p-6 mb-8">
            <h3 class="font-bold text-white mb-4">Monitoring Bandwidth Usage</h3>
            <canvas id="trafficChart" height="80"></canvas>
        </div>

        <!-- Sessions Table -->
        <div class="card overflow-hidden">
            <div class="p-6 border-b border-gray-700">
                <h3 class="font-bold text-white">Active Sessions</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="bg-gray-800 text-xs uppercase font-semibold text-gray-300">
                        <tr>
                            <th class="p-4">Username</th>
                            <th class="p-4">Region</th>
                            <th class="p-4">Voucher Code</th>
                            <th class="p-4">Duration</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse($activeUsersList as $user)
                            <tr class="hover:bg-gray-800/50 transition">
                                <td class="p-4 font-medium text-white">{{ $user->username }}</td>
                                <td class="p-4 text-gray-400">{{ $user->region ?? '-' }}</td>
                                <td
                                    class="p-4 font-mono text-emerald-400 bg-emerald-900/10 inline-block rounded my-2 px-2 py-1 mx-4">
                                    {{ $user->code }}
                                </td>
                                <td class="p-4">{{ $user->duration }} Hours</td>
                                <td class="p-4">
                                    @php
                                        $loginTime = \Carbon\Carbon::parse($user->login_at);
                                        $expirationTime = $loginTime->copy()->addHours($user->duration);
                                        $isExpired = now()->greaterThan($expirationTime);
                                    @endphp
                                    @if($isExpired)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-900/30 text-red-400">Non
                                            Active</span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-900/30 text-emerald-400">Active</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if($isExpired)
                                        <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus user {{ $user->username }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex items-center gap-2 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-600 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500">No active users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // --- Traffic Chart ---
        const ctx = document.getElementById('trafficChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Now', '-5s', '-10s', '-15s', '-20s', '-25s', '-30s'],
                datasets: [{
                    label: 'Usage (Mbps)',
                    data: [12, 19, 15, 25, 22, 30, 45],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 0
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#374151' }, ticks: { color: '#9ca3af' } },
                    x: { grid: { display: false }, ticks: { color: '#9ca3af' } }
                }
            }
        });

        // --- Leaflet OSM Logic ---
        document.addEventListener('DOMContentLoaded', () => {
            const villageCenter = [-7.2408, 109.5811];
            const map = L.map('map').setView(villageCenter, 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Detailed Dusun Data with high-precision organic polygons
            // Adjusted coordinates to target residential rooftops (based on school landmarks)
            const regionData = {
                'Dusun Lawen': {
                    center: [-7.2420, 109.5822],
                    aps: [[-7.2415, 109.5818], [-7.2425, 109.5825]],
                    polygon: [
                        [-7.2395, 109.5800], [-7.2405, 109.5840],
                        [-7.2435, 109.5845], [-7.2445, 109.5810],
                        [-7.2430, 109.5800], [-7.2410, 109.5795]
                    ],
                    color: '#10b981'
                },
                'Dusun Kendilwesi': {
                    center: [-7.2435, 109.5805],
                    aps: [[-7.2430, 109.5800], [-7.2440, 109.5810]],
                    polygon: [
                        [-7.2410, 109.5780], [-7.2420, 109.5810],
                        [-7.2450, 109.5820], [-7.2460, 109.5790],
                        [-7.2440, 109.5770]
                    ],
                    color: '#3b82f6'
                },
                'Dusun Lengsar': {
                    center: [-7.2395, 109.5775],
                    aps: [[-7.2390, 109.5770], [-7.2400, 109.5780]],
                    polygon: [
                        [-7.2370, 109.5760], [-7.2380, 109.5800],
                        [-7.2410, 109.5790], [-7.2405, 109.5750],
                        [-7.2385, 109.5745]
                    ],
                    color: '#a855f7'
                },
                'Dusun Jambu Mangli': {
                    center: [-7.2373, 109.5694],
                    aps: [[-7.2370, 109.5690], [-7.2376, 109.5700]],
                    polygon: [
                        [-7.2355, 109.5680], [-7.2360, 109.5720],
                        [-7.2385, 109.5710], [-7.2390, 109.5670],
                        [-7.2370, 109.5660]
                    ],
                    color: '#f97316'
                },
                'Dusun Pagiranja': {
                    center: [-7.2361, 109.5630],
                    aps: [[-7.2355, 109.5625], [-7.2365, 109.5635]],
                    polygon: [
                        [-7.2340, 109.5610], [-7.2350, 109.5650],
                        [-7.2375, 109.5660], [-7.2380, 109.5620],
                        [-7.2360, 109.5600]
                    ],
                    color: '#ec4899'
                }
            };

            // Global Variables for Highlighting Interaction
            window.activeMask = null;
            window.regionPolygons = {};

            // Village Perimeter (Outer Boundary) - Light white glow
            const villagePerimeter = [
                [-7.233, 109.558], [-7.233, 109.588],
                [-7.250, 109.588], [-7.250, 109.558]
            ];
            L.polygon(villagePerimeter, {
                color: '#ffffff', weight: 1, fill: false, opacity: 0.3, dashArray: '8, 8'
            }).addTo(map);

            const apIcon = L.divIcon({
                className: 'custom-ap-icon',
                html: `<div class="ap-signal-pulse"><svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path></svg></div>`,
                iconSize: [40, 40], iconAnchor: [20, 20]
            });

            const userIconTemplate = (colorClass) => L.divIcon({
                className: 'custom-user-icon',
                html: `<div class="user-marker ${colorClass} animate-bounce"></div>`,
                iconSize: [16, 16], iconAnchor: [8, 8]
            });

            // Draw Dusun Boundaries & APs
            Object.keys(regionData).forEach(name => {
                const dusun = regionData[name];

                // Store Polygon
                const poly = L.polygon(dusun.polygon, {
                    color: dusun.color, weight: 3, fillColor: dusun.color, fillOpacity: 0.1, opacity: 0.8
                }).addTo(map).bindPopup(`<b>${name}</b>`);

                window.regionPolygons[name] = poly;

                // APs & Radars (Centered on Houses)
                dusun.aps.forEach((coords, idx) => {
                    L.marker(coords, { icon: apIcon }).addTo(map).bindPopup(`<b>${name} - AP ${idx + 1}</b>`);
                    L.circle(coords, {
                        radius: 200, color: '#10b981', fillColor: '#10b981', fillOpacity: 0.05, weight: 1
                    }).addTo(map);
                });
            });

            // Process Active Users (Only show users that are still active)
            const activeUsers = @json($activeUsersList);
            activeUsers.forEach(user => {
                // Check if user is expired
                if (user.login_at) {
                    const loginTime = new Date(user.login_at);
                    const expirationTime = new Date(loginTime.getTime() + (user.duration * 60 * 60 * 1000));
                    const now = new Date();
                    const isExpired = now > expirationTime;

                    // Skip expired users - don't show them on map
                    if (isExpired) {
                        return;
                    }
                }

                const dusun = regionData[user.region];
                if (dusun) {
                    const jitterLat = (Math.random() - 0.5) * 0.0015;
                    const jitterLng = (Math.random() - 0.5) * 0.0015;
                    const userPos = [dusun.center[0] + jitterLat, dusun.center[1] + jitterLng];

                    let minDistance = Infinity;
                    dusun.aps.forEach(ap => {
                        const dist = map.distance(userPos, ap);
                        if (dist < minDistance) minDistance = dist;
                    });

                    let colorClass = 'user-red';
                    if (minDistance < 150) colorClass = 'user-green';
                    else if (minDistance < 350) colorClass = 'user-yellow';

                    L.marker(userPos, { icon: userIconTemplate(colorClass) }).addTo(map)
                        .bindPopup(`<b>User:</b> ${user.username}<br><b>Dusun:</b> ${user.region}<br><b>Dist:</b> ${Math.round(minDistance)}m`);

                    dusun.aps.forEach(ap => {
                        L.polyline([userPos, ap], { color: 'white', weight: 1, opacity: 0.15, dashArray: '4, 8' }).addTo(map);
                    });
                }
            });

            window.mapInstance = map;
            window.regionData = regionData;
        });

        // --- Controls with Dynamic Masking (Darken Effect) ---
        function highlightMapRegion(name) {
            const map = window.mapInstance;
            const region = window.regionData[name];

            if (!region || !map) return;

            // 1. Remove Previous Mask
            if (window.activeMask) {
                map.removeLayer(window.activeMask);
            }

            // 2. Create Outer World Bounds
            const worldBounds = [
                [-90, -180], [-90, 180], [90, 180], [90, -180], [-90, -180]
            ];

            // 3. Create Mask (Inverted Polygon)
            // Multipolygon: First ring is world, second ring is the "hole" (the region)
            window.activeMask = L.polygon([worldBounds, region.polygon], {
                color: 'black',
                weight: 0,
                fillColor: 'black',
                fillOpacity: 0.85, // Adjust for darkness
                className: 'mask-layer'
            }).addTo(map);

            // 4. Zoom and fly
            map.flyTo(region.center, 16, { animate: true, duration: 1.5 });

            // 5. Update UI Label
            const label = document.getElementById('region-label');
            const labelText = document.getElementById('label-text');
            labelText.innerText = `Focus: ${name.split(' ')[1]}`;
            label.classList.remove('opacity-0');
        }

        function resetMapRegion() {
            const map = window.mapInstance;
            if (!map) return;

            // Remove Mask
            if (window.activeMask) {
                map.removeLayer(window.activeMask);
                window.activeMask = null;
            }

            // Reset View
            map.flyTo([-7.2408, 109.5811], 15);
            document.getElementById('region-label').classList.add('opacity-0');
        }

        function toggleRegionMenu() {
            document.getElementById('region-menu').classList.toggle('hidden');
            document.getElementById('region-arrow').classList.toggle('rotate-180');
        }
    </script>
</body>

</html>