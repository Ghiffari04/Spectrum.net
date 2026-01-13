<!DOCTYPE html>
<html lang="id">

<head>
    <title>Network Simulator - SPECTRUM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet Resources -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        body {
            background-color: #111827;
            color: #f3f4f6;
            font-family: 'Inter', sans-serif;
            margin: 0;
            overflow: hidden;
        }

        /* Simulator Layout */
        .simulator-container {
            display: flex;
            height: 100vh;
        }

        .simulator-sidebar {
            width: 320px;
            background-color: #1f2937;
            border-right: 1px solid #374151;
            overflow-y: auto;
            padding: 24px;
        }

        .simulator-map-container {
            flex: 1;
            position: relative;
        }

        #simulator-map {
            width: 100%;
            height: 100%;
        }

        /* Tool Buttons */
        .tool-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .tool-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px;
            background: #374151;
            border: 2px solid transparent;
            border-radius: 12px;
            color: #9ca3af;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tool-btn:hover {
            background: #4b5563;
            border-color: #10b981;
            color: white;
            transform: translateY(-2px);
        }

        .tool-btn.active {
            background: #10b981;
            border-color: #10b981;
            color: white;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
        }

        .tool-icon {
            font-size: 32px;
        }

        .tool-label {
            font-size: 12px;
            font-weight: 600;
        }

        /* Stats Panel */
        .stats-panel {
            background: #374151;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #4b5563;
        }

        .stat-item:last-child {
            border-bottom: none;
        }

        .stat-label {
            color: #9ca3af;
            font-size: 13px;
        }

        .stat-value {
            font-weight: bold;
            font-size: 14px;
        }

        /* Network Elements on Map */
        .network-element {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            background: rgba(31, 41, 55, 0.95);
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
        }

        .element-label {
            font-size: 10px;
            font-weight: bold;
            color: white;
            text-align: center;
            margin-top: 4px;
        }

        .router-element {
            border: 3px solid #3b82f6;
        }

        .ap-element {
            border: 3px solid #10b981;
        }

        .device-element {
            border: 3px solid #a855f7;
        }

        .house-element {
            border: 2px solid #f59e0b;
            background: rgba(245, 158, 11, 0.2);
        }

        /* Leaflet Dark Mode */
        .leaflet-tile-pane {
            filter: brightness(0.6) invert(1) contrast(3) hue-rotate(200deg) saturate(0.3) brightness(0.7);
        }

        /* Tutorial Overlay */
        .tutorial-overlay {
            position: fixed;
            top: 20px;
            left: 340px;
            /* Start after sidebar with gap */
            right: 20px;
            bottom: 20px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            pointer-events: none;
            /* Allow clicks to pass through to map */
            justify-content: flex-end;
            /* Align panel to bottom */
            align-items: flex-end;
            /* Align panel to right */
        }

        .tutorial-overlay.hidden {
            display: none;
        }

        .tutorial-progress {
            background: #1f2937;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 12px;
            width: 350px;
            pointer-events: auto;
            /* Keep progress bar interactive */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid #374151;
        }

        .progress-bar {
            height: 10px;
            background: #374151;
            border-radius: 5px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #3b82f6);
            transition: width 0.5s ease;
        }

        .progress-text {
            color: #9ca3af;
            font-size: 14px;
            text-align: center;
        }

        .tutorial-panel {
            background: #1f2937;
            border-radius: 16px;
            padding: 24px;
            width: 400px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            pointer-events: auto;
            /* Keep panel interactive */
            border: 1px solid #374151;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            max-height: 80vh;
            overflow-y: auto;
        }

        .tutorial-panel.minimized {
            transform: translateY(calc(100% - 60px));
            opacity: 0.9;
        }

        .minimize-btn {
            background: #374151;
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #374151;
        }

        .panel-header h3 {
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        .difficulty-badge {
            background: #10b981;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .current-step {
            margin-bottom: 24px;
        }

        .step-number {
            color: #10b981;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .current-step h4 {
            color: white;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .current-step p {
            color: #d1d5db;
            font-size: 16px;
            line-height: 1.6;
        }

        .hint-section {
            margin: 20px 0;
        }

        .hint-toggle {
            background: #374151;
            color: #10b981;
            border: 2px solid #10b981;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .hint-toggle:hover {
            background: #10b981;
            color: white;
        }

        .hint-content {
            margin-top: 12px;
            padding: 16px;
            background: #374151;
            border-left: 4px solid #10b981;
            border-radius: 8px;
        }

        .hint-content.hidden {
            display: none;
        }

        .hint-content p {
            color: #d1d5db;
            font-size: 14px;
            font-style: italic;
            margin: 0;
        }

        .help-section {
            background: #374151;
            padding: 16px;
            border-radius: 8px;
            margin: 16px 0;
        }

        .help-text {
            color: #9ca3af;
            font-size: 13px;
            margin: 0;
        }

        .validation-status {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border-radius: 8px;
            margin: 20px 0;
            transition: all 0.3s;
        }

        .validation-status.waiting {
            background: #374151;
            border: 2px solid #4b5563;
        }

        .validation-status.success {
            background: rgba(16, 185, 129, 0.15);
            border: 2px solid #10b981;
            animation: pulse-success 0.5s;
        }

        .validation-status.error {
            background: rgba(239, 68, 68, 0.15);
            border: 2px solid #ef4444;
        }

        .status-icon {
            font-size: 28px;
        }

        .status-text {
            color: white;
            font-size: 15px;
            font-weight: 500;
        }

        .panel-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #374151;
        }

        .btn-primary,
        .btn-secondary,
        .btn-success {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            font-size: 14px;
        }

        .btn-primary {
            background: #10b981;
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-primary:disabled {
            background: #374151;
            color: #6b7280;
            cursor: not-allowed;
        }

        .btn-secondary {
            background: #374151;
            color: #d1d5db;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        @keyframes pulse-success {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }
        }

        /* Hint Arrow */
        .hint-arrow {
            position: absolute;
            z-index: 10000;
            animation: bounce 1s infinite;
            pointer-events: none;
        }

        .hint-arrow.hidden {
            display: none;
        }

        .arrow-head {
            font-size: 48px;
            text-align: center;
            filter: drop-shadow(0 0 10px rgba(16, 185, 129, 0.8));
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        .pulse-highlight {
            animation: pulse-highlight 1.5s infinite;
        }

        @keyframes pulse-highlight {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        /* Study Case Selection */
        .study-case-card {
            background: #374151;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid transparent;
        }

        .study-case-card:hover {
            background: #4b5563;
            border-color: #10b981;
            transform: translateX(4px);
        }

        .case-title {
            color: white;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .case-meta {
            display: flex;
            gap: 12px;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>

<body>
    <div class="simulator-container">
        <!-- Sidebar -->
        <div class="simulator-sidebar">
            <div class="mb-6">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-emerald-400 hover:text-emerald-300 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Dashboard
                </a>
            </div>

            <h2 class="text-2xl font-bold text-white mb-2">🎮 Network Simulator</h2>
            <p class="text-gray-400 text-sm mb-6">Interactive learning experience</p>

            <!-- Study Case Selection -->
            <div id="study-case-selection" class="mb-6">
                <h3 class="text-white font-bold mb-3">📚 Select Study Case:</h3>

                <div class="study-case-card" onclick="startStudyCase('basic-setup')">
                    <div class="case-title">⭐ Level 1: Lawen Gateway</div>
                    <div class="case-meta">
                        <span>Beginner</span>
                        <span>•</span>
                        <span>2 min</span>
                    </div>
                </div>

                <div class="study-case-card" onclick="startStudyCase('optimal-placement')">
                    <div class="case-title">⭐⭐ Level 2: Kendilwesi Link</div>
                    <div class="case-meta">
                        <span>Easy</span>
                        <span>•</span>
                        <span>3 min</span>
                    </div>
                </div>

                <div class="study-case-card" onclick="startStudyCase('signal-optimization')">
                    <div class="case-title">⭐⭐⭐ Level 3: Central Backbone</div>
                    <div class="case-meta">
                        <span>Medium</span>
                        <span>•</span>
                        <span>4 min</span>
                    </div>
                </div>

                <div class="study-case-card" onclick="startStudyCase('budget-challenge')">
                    <div class="case-title">⭐⭐⭐⭐ Level 4: Western Expansion</div>
                    <div class="case-meta">
                        <span>Hard</span>
                        <span>•</span>
                        <span>5 min</span>
                    </div>
                </div>

                <div class="study-case-card" onclick="startStudyCase('real-world')">
                    <div class="case-title">⭐⭐⭐⭐⭐ Level 5: Full Village Network</div>
                    <div class="case-meta">
                        <span>Expert</span>
                        <span>•</span>
                        <span>6-8 min</span>
                    </div>
                </div>

                <div class="study-case-card border-emerald-500/30 bg-emerald-500/10 hover:bg-emerald-500/20"
                    onclick="startSandboxMode()">
                    <div class="case-title text-emerald-400">🌐 Free Network Mapping</div>
                    <div class="case-meta">
                        <span>Sandbox</span>
                        <span>•</span>
                        <span>Unlimited</span>
                    </div>
                </div>
            </div>

            <!-- Tools (hidden initially, shown during tutorial) -->
            <div id="simulator-tools" class="hidden">
                <h3 class="text-white font-bold mb-3">🛠️ Tools:</h3>

                <div class="tool-grid">
                    <button class="tool-btn" data-tool="ap" onclick="selectTool('ap')">
                        <div class="tool-icon">
                            <svg viewBox="0 0 100 100" class="w-8 h-8" fill="currentColor">
                                <circle cx="50" cy="50" r="12" />
                                <path d="M68 32 A 30 30 0 0 1 68 68" fill="none" stroke="currentColor" stroke-width="8"
                                    stroke-linecap="round" />
                                <path d="M84 18 A 50 50 0 0 1 84 82" fill="none" stroke="currentColor" stroke-width="8"
                                    stroke-linecap="round" />
                                <path d="M32 32 A 30 30 0 0 0 32 68" fill="none" stroke="currentColor" stroke-width="8"
                                    stroke-linecap="round" />
                                <path d="M16 18 A 50 50 0 0 0 16 82" fill="none" stroke="currentColor" stroke-width="8"
                                    stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="tool-label">Access Point</div>
                    </button>

                    <button class="tool-btn" data-tool="phone" onclick="selectTool('phone')">
                        <div class="tool-icon">
                            <svg viewBox="0 0 24 24" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                <line x1="12" y1="18" x2="12" y2="18"></line>
                                <path d="M10 2a2 2 0 0 1 4 0"></path>
                            </svg>
                        </div>
                        <div class="tool-label">Phone</div>
                    </button>

                    <button class="tool-btn" data-tool="laptop" onclick="selectTool('laptop')">
                        <div class="tool-icon">
                            <svg viewBox="0 0 24 24" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="2" y1="20" x2="22" y2="20"></line>
                                <path d="M10 17h4"></path>
                            </svg>
                        </div>
                        <div class="tool-label">Laptop</div>
                    </button>

                    <button class="tool-btn" data-tool="delete" onclick="selectTool('delete')">
                        <div class="tool-icon">🗑️</div>
                        <div class="tool-label">Delete</div>
                    </button>

                    <button id="mapping-btn" class="tool-btn col-span-2" onclick="toggleNetworkMapping()">
                        <div class="tool-icon">🗺️</div>
                        <div class="tool-label">Network Mapping</div>
                    </button>
                </div>

                <div class="mt-4 space-y-2">
                    <button onclick="clearAll()" class="btn-secondary w-full">Clear All</button>
                    <button onclick="resetSimulator()" class="btn-primary w-full">Reset</button>
                </div>
            </div>

            <!-- Stats Panel -->
            <div id="stats-panel" class="stats-panel hidden">
                <h4 class="text-emerald-400 font-bold mb-3">📊 Real-time Stats</h4>
                <div class="stat-item">
                    <span class="stat-label">Access Points:</span>
                    <span id="stat-aps" class="stat-value text-emerald-400">0</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Devices:</span>
                    <span id="stat-devices" class="stat-value text-purple-400">0</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Avg Signal:</span>
                    <span id="stat-signal" class="stat-value text-yellow-400">0%</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Coverage:</span>
                    <span id="stat-coverage" class="stat-value text-cyan-400">0%</span>
                </div>

                <!-- Dusun Coverage stats (hidden by default) -->
                <div id="dusun-stats" class="mt-4 pt-4 border-t border-gray-600 hidden">
                    <h5 class="text-white text-xs font-bold mb-2 flex items-center gap-2">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                        DUSUN COVERAGE
                    </h5>
                    <div id="dusun-list" class="space-y-2">
                        <!-- Dynamic content -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Container -->
        <div class="simulator-map-container">
            <div id="simulator-map"></div>
        </div>
    </div>

    <!-- Tutorial Overlay -->
    <div id="tutorial-overlay" class="tutorial-overlay hidden">
        <!-- Progress Bar -->
        <div class="tutorial-progress">
            <div class="progress-bar">
                <div id="progress-fill" class="progress-fill" style="width: 0%"></div>
            </div>
            <div class="progress-text" id="progress-text">Step 1 of 7</div>
        </div>

        <div class="tutorial-panel" id="tutorial-panel">
            <div class="panel-header">
                <div class="flex flex-col">
                    <h3 id="tutorial-title">Study Case #1: Basic Setup</h3>
                    <div class="difficulty-badge mt-1" id="difficulty-badge">⭐ Beginner</div>
                </div>
                <button onclick="toggleMinimize()" class="minimize-btn" id="minimize-btn">
                    ➖ Minimize
                </button>
            </div>

            <div class="panel-body">
                <!-- Current Step -->
                <div class="current-step">
                    <div class="step-number">Step <span id="step-num">1</span></div>
                    <h4 id="step-title">Pilih Tool Router</h4>
                    <p id="step-instruction">Klik tombol "Router" di toolbar sebelah kiri</p>
                </div>

                <!-- Hint -->
                <div class="hint-section">
                    <button onclick="toggleHint()" class="hint-toggle">
                        💡 Show Hint
                    </button>
                    <div id="hint-content" class="hint-content hidden">
                        <p id="hint-text">Router memiliki icon 📡 berwarna biru</p>
                    </div>
                </div>

                <!-- Help Text -->
                <div class="help-section">
                    <p id="help-text" class="help-text">
                        Router adalah perangkat utama yang menyediakan koneksi internet
                    </p>
                </div>

                <!-- Validation Status -->
                <div id="validation-status" class="validation-status waiting">
                    <div class="status-icon">⏳</div>
                    <span class="status-text">Waiting for action...</span>
                </div>
            </div>

            <div class="panel-footer">
                <button onclick="skipTutorial()" class="btn-secondary">
                    Skip Tutorial
                </button>
                <button onclick="nextStep()" id="next-btn" class="btn-primary" disabled>
                    Next Step →
                </button>
            </div>
        </div>
    </div>

    <!-- Visual Hint Arrow -->
    <div id="hint-arrow" class="hint-arrow hidden">
        <div class="arrow-head">👇</div>
    </div>

    <script src="{{ asset('js/simulator.js') }}"></script>
</body>

</html>