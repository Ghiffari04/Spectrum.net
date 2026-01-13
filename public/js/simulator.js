// ==========================================
// NETWORK SIMULATOR - MAIN JAVASCRIPT
// ==========================================

// Global Variables
let simulatorMap = null;
let selectedTool = null;
let networkElements = {
    aps: [],
    devices: [],
    houses: []
};

// Mapping State
let mappingActive = false;
const dusunData = {
    'Lawen': { color: '#3b82f6', houses: [] },
    'Kendilwesi': { color: '#10b981', houses: [] },
    'Lengsar': { color: '#f59e0b', houses: [] },
    'Jambu Mangli': { color: '#a855f7', houses: [] },
    'Pagiranja': { color: '#ec4899', houses: [] }
};

// Tutorial State
let tutorialActive = false;
let currentStudyCase = null;
let currentStep = 0;
let startTime = null;
let validationInterval = null;

// ==========================================
// INITIALIZATION
// ==========================================

document.addEventListener('DOMContentLoaded', () => {
    initializeMap();
});

function initializeMap() {
    const villageCenter = [-7.2408, 109.5811];
    simulatorMap = L.map('simulator-map').setView(villageCenter, 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(simulatorMap);

    // Click handler for placing elements
    simulatorMap.on('click', function (e) {
        if (selectedTool) {
            placeElement(e.latlng, selectedTool);
        }
    });
}

// ==========================================
// STUDY CASE DEFINITIONS
// ==========================================

const studyCases = {
    'basic-setup': {
        id: 'basic-setup',
        title: '🎓 Level 1: Lawen Gateway',
        description: 'Mulai perjalanan Anda di Dusun Lawen. Pasang router pusat untuk mencakup rumah-rumah di Lawen.',
        difficulty: 'Beginner',
        difficultyStars: 1,
        estimatedTime: '2 menit',

        initialSetup: {
            houses: [
                { position: [-7.2420, 109.5822], name: 'Lawen 1' },
                { position: [-7.2425, 109.5830], name: 'Lawen 2' },
                { position: [-7.2415, 109.5815], name: 'Lawen 3' }
            ]
        },

        steps: [
            {
                step: 1,
                title: 'Tempatkan Access Point di Lawen',
                instruction: 'Pilih tool Access Point dan tempatkan di tengah Dusun Lawen',
                hint: 'Dusun Lawen adalah titik awal internet masuk ke desa',
                validation: () => networkElements.aps.length > 0,
                highlightElement: '[data-tool="ap"]'
            },
            {
                step: 2,
                title: 'Cakupan Lawen',
                instruction: 'Pastikan 3 rumah di Lawen masuk dalam lingkaran hijau',
                hint: 'Geser AP jika ada yang tertinggal',
                validation: () => calculateTotalCoverage() >= 100
            },
            {
                step: 3,
                title: 'Hasil Akhir',
                instruction: 'Pasang 3 device di rumah Lawen dan raih signal 60%+',
                hint: 'Ini adalah standar minimal kualitas SPECTRUM',
                validation: () => {
                    if (networkElements.devices.length < 3) return false;
                    const good = networkElements.devices.filter(d => d.signalStrength >= 60).length;
                    updateValidationStatus('waiting', `Progress: ${good}/3 devices ok`);
                    return good >= 3;
                }
            }
        ],

        successCriteria: { minDevices: 3, minSignalStrength: 60, minCoverage: 100 },
        rewards: { badge: '🥉 Lawen Pioneer', points: 100 }
    },

    'optimal-placement': {
        id: 'optimal-placement',
        title: '🎓 Level 2: Kendilwesi Link',
        description: 'Perluas jaringan ke Dusun Kendilwesi menggunakan relay Access Point.',
        difficulty: 'Easy',
        difficultyStars: 2,
        estimatedTime: '3 menit',

        initialSetup: {
            houses: [
                { position: [-7.2420, 109.5822], name: 'Lawen 1' },
                { position: [-7.2425, 109.5830], name: 'Lawen 2' },
                { position: [-7.2415, 109.5815], name: 'Lawen 3' },
                { position: [-7.2435, 109.5805], name: 'Kendilwesi 1' },
                { position: [-7.2442, 109.5812], name: 'Kendilwesi 2' },
                { position: [-7.2430, 109.5798], name: 'Kendilwesi 3' }
            ]
        },

        steps: [
            {
                step: 1,
                title: 'Access Point Utama',
                instruction: 'Pasang Access Point di Lawen terlebih dahulu',
                validation: () => networkElements.aps.length > 0
            },
            {
                step: 2,
                title: 'Gunakan Access Point Tambahan',
                instruction: 'Pasang satu AP lagi di Kendilwesi untuk meneruskan sinyal Lawen',
                hint: 'AP akan terhubung otomatis via wireless relay',
                validation: () => networkElements.aps.length > 1
            },
            {
                step: 3,
                title: 'Double Coverage',
                instruction: 'Pastikan kedua dusun (6 rumah) sudah ter-cover 100%',
                validation: () => calculateTotalCoverage() >= 100
            }
        ],

        successCriteria: { minDevices: 5, minSignalStrength: 65, minCoverage: 100 },
        rewards: { badge: '🥈 Relay Specialist', points: 200 }
    },

    'signal-optimization': {
        id: 'signal-optimization',
        title: '🎓 Level 3: Central Backbone',
        description: 'Hubungkan 3 dusun utama: Lawen, Kendilwesi, dan Lengsar.',
        difficulty: 'Medium',
        difficultyStars: 3,
        estimatedTime: '4 menit',

        initialSetup: {
            houses: [
                { position: [-7.2420, 109.5822], name: 'Lawen' },
                { position: [-7.2435, 109.5805], name: 'Kendilwesi' },
                { position: [-7.2395, 109.5775], name: 'Lengsar' },
                { position: [-7.2402, 109.5785], name: 'Lengsar 2' }
            ]
        },

        steps: [
            {
                step: 1,
                title: 'Bangun Jaringan 3 Titik',
                instruction: 'Pastikan ada koneksi stabil dari Lawen ke Lengsar via Kendilwesi',
                validation: () => networkElements.aps.length >= 2 && calculateTotalCoverage() >= 100
            }
        ],

        successCriteria: { minDevices: 8, minSignalStrength: 70, minCoverage: 100 },
        rewards: { badge: '🥇 Network Architect', points: 300 }
    },

    'budget-challenge': {
        id: 'budget-challenge',
        title: '🎓 Level 4: Western Expansion',
        description: 'Capai Jambu Mangli. Jarak semakin jauh, butuh penempatan yang efisien.',
        difficulty: 'Hard',
        difficultyStars: 4,
        estimatedTime: '5 menit',

        initialSetup: {
            houses: [
                { position: [-7.2420, 109.5822], name: 'Lawen' },
                { position: [-7.2435, 109.5805], name: 'Kendilwesi' },
                { position: [-7.2395, 109.5775], name: 'Lengsar' },
                { position: [-7.2373, 109.5694], name: 'Jambu 1' },
                { position: [-7.2378, 109.5702], name: 'Jambu 2' }
            ]
        },

        steps: [
            {
                step: 1,
                title: 'Bridge ke Jambu Mangli',
                instruction: 'Tarik jaringan hingga mencakup perbatasan Jambu Mangli',
                validation: () => calculateTotalCoverage() >= 100
            }
        ],

        successCriteria: { minDevices: 10, minSignalStrength: 70, minCoverage: 100 },
        rewards: { badge: '💎 Spectrum Master', points: 400 }
    },

    'real-world': {
        id: 'real-world',
        title: '🎓 Level 5: Full Village Network',
        description: 'Tantangan puncak! Hubungkan seluruh 5 dusun dari Lawen hingga Pagiranja.',
        difficulty: 'Expert',
        difficultyStars: 5,
        estimatedTime: '6-8 menit',

        initialSetup: {
            houses: [
                // Dusun Lawen
                { position: [-7.2420, 109.5822], name: 'Lawen 1' },
                { position: [-7.2425, 109.5830], name: 'Lawen 2' },
                { position: [-7.2415, 109.5815], name: 'Lawen 3' },
                // Dusun Kendilwesi
                { position: [-7.2435, 109.5805], name: 'Kendilwesi 1' },
                { position: [-7.2442, 109.5812], name: 'Kendilwesi 2' },
                { position: [-7.2430, 109.5798], name: 'Kendilwesi 3' },
                // Dusun Lengsar
                { position: [-7.2395, 109.5775], name: 'Lengsar 1' },
                { position: [-7.2402, 109.5785], name: 'Lengsar 2' },
                { position: [-7.2388, 109.5765], name: 'Lengsar 3' },
                // Dusun Jambu Mangli
                { position: [-7.2373, 109.5694], name: 'Jambu 1' },
                { position: [-7.2378, 109.5702], name: 'Jambu 2' },
                { position: [-7.2368, 109.5686], name: 'Jambu 3' },
                // Dusun Pagiranja
                { position: [-7.2361, 109.5630], name: 'Pagiranja 1' },
                { position: [-7.2368, 109.5640], name: 'Pagiranja 2' },
                { position: [-7.2354, 109.5620], name: 'Pagiranja 3' }
            ]
        },

        steps: [
            {
                step: 1,
                title: 'Access Point Utama (Gateway)',
                instruction: 'Pasang Access Point di Lawen',
                validation: () => networkElements.aps.length > 0
            },
            {
                step: 2,
                title: 'Membangun Relay',
                instruction: 'Pasang AP di Kendilwesi dan Lengsar',
                validation: () => networkElements.aps.length >= 3
            },
            {
                step: 3,
                title: 'Jangkauan Barat',
                instruction: 'Tarik AP hingga ke Jambu Mangli and Pagiranja',
                validation: () => networkElements.aps.length >= 5
            },
            {
                step: 4,
                title: 'Uji Coba Pengguna (Expert)',
                instruction: 'Pasang minimal 5 device yang tersebar di semua dusun',
                validation: () => networkElements.devices.length >= 5
            },
            {
                step: 5,
                title: 'Optimasi Akhir',
                instruction: 'Pastikan Coverage 100% dan Rata-rata Sinyal 75%+',
                validation: () => {
                    const coverage = calculateTotalCoverage();
                    const avg = Math.round(networkElements.devices.reduce((sum, d) => sum + d.signalStrength, 0) / networkElements.devices.length);
                    updateValidationStatus('waiting', `Coverage: ${coverage}%, Signal: ${avg}%`);
                    return coverage >= 100 && avg >= 75;
                }
            }
        ],

        successCriteria: { minDevices: 5, minSignalStrength: 75, minCoverage: 100 },
        rewards: { badge: '👑 SPECTRUM Grand Architect', points: 500 }
    }
};

// ==========================================
// STUDY CASE CONTROL
// ==========================================

function startStudyCase(caseId) {
    currentStudyCase = studyCases[caseId];
    currentStep = 0;
    tutorialActive = true;
    startTime = Date.now();

    // Hide study case selection
    document.getElementById('study-case-selection').classList.add('hidden');

    // Show tools and stats
    document.getElementById('simulator-tools').classList.remove('hidden');
    document.getElementById('stats-panel').classList.remove('hidden');

    // Show tutorial overlay
    document.getElementById('tutorial-overlay').classList.remove('hidden');

    // Ensure map is correctly sized after UI changes
    setTimeout(() => {
        simulatorMap.invalidateSize();
        // Setup study case after size is valid
        setupStudyCase();
        // Show first step
        showStep(0);
        // Start validation loop
        startValidationLoop();
    }, 100);
}

function startSandboxMode() {
    tutorialActive = false;
    currentStudyCase = {
        title: '🌐 Free Network Mapping',
        difficulty: 'Sandbox',
        difficultyStars: 0,
        initialSetup: {
            houses: [
                ...studyCases['real-world'].initialSetup.houses
            ]
        }
    };

    // Hide selection
    document.getElementById('study-case-selection').classList.add('hidden');

    // Show tools and stats
    document.getElementById('simulator-tools').classList.remove('hidden');
    document.getElementById('stats-panel').classList.remove('hidden');

    // Hide tutorial overlay (ensure it's hidden)
    document.getElementById('tutorial-overlay').classList.add('hidden');

    setTimeout(() => {
        simulatorMap.invalidateSize();
        setupStudyCase();
        // Auto-enable mapping for sandbox
        toggleNetworkMapping();
    }, 100);
}

function setupStudyCase() {
    // Clear existing elements
    clearAll();

    const houseMarkers = [];

    // Place houses from initial setup
    if (currentStudyCase.initialSetup.houses) {
        currentStudyCase.initialSetup.houses.forEach(house => {
            const marker = placeHouseMarker(house.position, house.name);
            houseMarkers.push(marker);
        });
    }

    // Fit map bounds to show all houses
    if (houseMarkers.length > 0) {
        const group = new L.featureGroup(houseMarkers);
        simulatorMap.fitBounds(group.getBounds().pad(0.5));
    }

    // Update tutorial info
    document.getElementById('tutorial-title').textContent = currentStudyCase.title;
    const stars = '⭐'.repeat(currentStudyCase.difficultyStars);
    document.getElementById('difficulty-badge').textContent = `${stars} ${currentStudyCase.difficulty}`;
}

function showStep(stepIndex) {
    const step = currentStudyCase.steps[stepIndex];

    // Update UI
    document.getElementById('step-num').textContent = stepIndex + 1;
    document.getElementById('step-title').textContent = step.title;
    document.getElementById('step-instruction').textContent = step.instruction;
    document.getElementById('hint-text').textContent = step.hint;
    document.getElementById('help-text').textContent = step.helpText;

    // Update progress
    const progress = ((stepIndex + 1) / currentStudyCase.steps.length) * 100;
    document.getElementById('progress-fill').style.width = progress + '%';
    document.getElementById('progress-text').textContent =
        `Step ${stepIndex + 1} of ${currentStudyCase.steps.length}`;

    // Reset validation status
    updateValidationStatus('waiting');

    // Disable next button
    document.getElementById('next-btn').disabled = true;

    // Hide hint content
    document.getElementById('hint-content').classList.add('hidden');

    // Show visual hint if applicable
    showVisualHint(step);
}

function nextStep() {
    currentStep++;

    if (currentStep >= currentStudyCase.steps.length) {
        completeTutorial();
    } else {
        showStep(currentStep);
    }
}

function skipTutorial() {
    if (confirm('Are you sure you want to skip this tutorial?')) {
        endTutorial();
    }
}

function endTutorial() {
    tutorialActive = false;

    if (validationInterval) {
        clearInterval(validationInterval);
    }

    // Hide tutorial overlay
    document.getElementById('tutorial-overlay').classList.add('hidden');

    // Show study case selection
    document.getElementById('study-case-selection').classList.remove('hidden');

    // Hide tools and stats
    document.getElementById('simulator-tools').classList.add('hidden');
    document.getElementById('stats-panel').classList.add('hidden');

    // Clear map
    clearAll();
}

// ==========================================
// VALIDATION
// ==========================================

function startValidationLoop() {
    if (validationInterval) {
        clearInterval(validationInterval);
    }

    validationInterval = setInterval(() => {
        if (!tutorialActive) {
            clearInterval(validationInterval);
            return;
        }

        const step = currentStudyCase.steps[currentStep];

        if (step.validation()) {
            updateValidationStatus('success');
            document.getElementById('next-btn').disabled = false;
        } else if (step.step === 7) {
            // Keep status text updated for step 7
            // Step 7 validation already calls updateValidationStatus inside
        }
    }, 500);
}

function updateValidationStatus(status, customText = null) {
    const statusEl = document.getElementById('validation-status');
    const iconEl = statusEl.querySelector('.status-icon');
    const textEl = statusEl.querySelector('.status-text');

    statusEl.className = 'validation-status ' + status;

    switch (status) {
        case 'waiting':
            iconEl.textContent = '⏳';
            textEl.textContent = customText || 'Waiting for action...';
            break;
        case 'success':
            iconEl.textContent = '✅';
            textEl.textContent = customText || 'Great! Step completed!';
            playSuccessSound();
            break;
        case 'error':
            iconEl.textContent = '❌';
            textEl.textContent = customText || 'Not quite right. Try again!';
            break;
    }
}

function completeTutorial() {
    tutorialActive = false;

    if (validationInterval) {
        clearInterval(validationInterval);
    }

    const elapsedTime = Math.round((Date.now() - startTime) / 1000);

    // Hide tutorial overlay
    document.getElementById('tutorial-overlay').classList.add('hidden');

    // Show completion modal
    showCompletionModal(elapsedTime);
}

function showCompletionModal(elapsedTime) {
    const minutes = Math.floor(elapsedTime / 60);
    const seconds = elapsedTime % 60;
    const timeStr = `${minutes}m ${seconds}s`;

    const avgSignal = networkElements.devices.length > 0
        ? Math.round(networkElements.devices.reduce((sum, d) => sum + d.signalStrength, 0) / networkElements.devices.length)
        : 0;

    const coverage = calculateTotalCoverage();

    const modal = document.createElement('div');
    modal.className = 'tutorial-overlay';
    modal.innerHTML = `
        <div class="tutorial-panel" style="max-width: 600px;">
            <div style="text-align: center;">
                <div style="font-size: 80px; margin-bottom: 20px; animation: celebration-bounce 0.5s;">🎉</div>
                <h2 style="color: white; font-size: 32px; margin-bottom: 16px;">Congratulations!</h2>
                <p style="color: #d1d5db; font-size: 18px; margin-bottom: 32px;">
                    You completed: <strong>${currentStudyCase.title}</strong>
                </p>
                
                <div style="display: flex; justify-content: center; gap: 32px; margin: 32px 0;">
                    <div style="text-align: center;">
                        <div style="font-size: 48px;">${currentStudyCase.rewards.badge}</div>
                        <div style="color: #10b981; font-weight: bold; margin-top: 8px;">Badge Earned</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 48px;">⭐</div>
                        <div style="color: #10b981; font-weight: bold; margin-top: 8px;">+${currentStudyCase.rewards.points} Points</div>
                    </div>
                </div>
                
                <div style="background: #374151; padding: 20px; border-radius: 12px; margin: 24px 0; text-align: left;">
                    <h3 style="color: white; margin-bottom: 16px;">📊 Your Performance:</h3>
                    <div style="color: #d1d5db;">
                        <div style="padding: 8px 0; border-bottom: 1px solid #4b5563;">Time: ${timeStr}</div>
                        <div style="padding: 8px 0; border-bottom: 1px solid #4b5563;">Access Points: ${networkElements.aps.length}</div>
                        <div style="padding: 8px 0; border-bottom: 1px solid #4b5563;">Devices: ${networkElements.devices.length}</div>
                        <div style="padding: 8px 0; border-bottom: 1px solid #4b5563;">Avg Signal: ${avgSignal}%</div>
                        <div style="padding: 8px 0;">Coverage: ${coverage}%</div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button onclick="closeCompletionModal()" class="btn-secondary">
                        Close
                    </button>
                    <button onclick="backToSelection()" class="btn-primary">
                        Try Another Challenge
                    </button>
                </div>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Show confetti
    showConfetti();
}

window.closeCompletionModal = function () {
    const modal = document.querySelector('.tutorial-overlay:not(#tutorial-overlay)');
    if (modal) {
        modal.remove();
    }
    endTutorial();
};

window.backToSelection = function () {
    closeCompletionModal();
};

// ==========================================
// TOOL SELECTION
// ==========================================

function selectTool(tool) {
    const mapContainer = document.getElementById('simulator-map');

    // Toggle off if clicking the same tool again
    if (selectedTool === tool) {
        selectedTool = null;
        document.querySelectorAll('.tool-btn').forEach(btn => {
            btn.classList.remove('active', 'pulse-highlight');
        });
        mapContainer.style.cursor = ''; // Restore default cursor
        return;
    }

    selectedTool = tool;

    // Update UI
    document.querySelectorAll('.tool-btn').forEach(btn => {
        btn.classList.remove('active', 'pulse-highlight');
    });

    const selectedBtn = document.querySelector(`[data-tool="${tool}"]`);
    if (selectedBtn) {
        selectedBtn.classList.add('active');
    }

    // Change cursor
    mapContainer.style.cursor = tool === 'delete' ? 'not-allowed' : 'crosshair';
}

// ==========================================
// PLACE ELEMENTS
// ==========================================

function placeElement(latlng, type) {
    console.log('Placing element:', type, 'at', latlng);

    switch (type) {
        case 'ap':
            placeAccessPoint(latlng);
            break;
        case 'phone':
            placeDevice(latlng, 'phone');
            break;
        case 'laptop':
            placeDevice(latlng, 'laptop');
            break;
    }

    // CRITICAL: Update all connections whenever a new node is placed
    updateDeviceConnections();
    updateStats();
}

function placeAccessPoint(latlng) {
    const apIcon = L.divIcon({
        className: 'custom-ap-icon',
        html: `
            <div class="network-element ap-element" style="border-color: #10b981; box-shadow: 0 0 15px rgba(16, 185, 129, 0.4);">
                <svg viewBox="0 0 100 100" style="width: 28px; height: 28px; color: #10b981;" fill="currentColor">
                    <circle cx="50" cy="50" r="12"/>
                    <path d="M68 32 A 30 30 0 0 1 68 68" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round"/>
                    <path d="M84 18 A 50 50 0 0 1 84 82" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round"/>
                    <path d="M32 32 A 30 30 0 0 0 32 68" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round"/>
                    <path d="M16 18 A 50 50 0 0 0 16 82" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round"/>
                </svg>
                <div class="element-label" style="color: #10b981;">AP</div>
            </div>
        `,
        iconSize: [50, 50],
        iconAnchor: [25, 25]
    });

    const marker = L.marker(latlng, {
        icon: apIcon,
        draggable: true
    }).addTo(simulatorMap);

    const coverage = L.circle(latlng, {
        radius: 200,
        color: '#10b981',
        fillColor: '#10b981',
        fillOpacity: 0.15,
        weight: 2
    }).addTo(simulatorMap);

    const apId = 'ap-' + Date.now();
    networkElements.aps.push({
        id: apId,
        marker: marker,
        coverage: coverage,
        position: latlng,
        range: 200,
        bandwidth: 50
    });

    marker.on('drag', function (e) {
        coverage.setLatLng(e.latlng);
        const ap = networkElements.aps.find(a => a.id === apId);
        if (ap) ap.position = e.latlng;
        updateDeviceConnections();
        updateStats();
    });

    marker.on('click', function () {
        if (selectedTool === 'delete') {
            deleteElement(apId, 'ap');
        }
    });

    marker.bindPopup(`<b>Access Point</b><br>Range: 200m<br>Bandwidth: 50 Mbps`);
}

function placeDevice(latlng, subType = 'phone') {
    const signalInfo = calculateSignalStrength(latlng);

    const deviceIconContent = subType === 'laptop'
        ? `<svg viewBox="0 0 24 24" style="width: 24px; height: 24px; color: #a855f7;" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                <line x1="2" y1="20" x2="22" y2="20"></line>
                <path d="M10 17h4"></path>
           </svg>`
        : `<svg viewBox="0 0 24 24" style="width: 24px; height: 24px; color: #a855f7;" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                <line x1="12" y1="18" x2="12" y2="18"></line>
                <path d="M10 2a2 2 0 0 1 4 0"></path>
           </svg>`;

    const deviceIcon = L.divIcon({
        className: 'custom-device-icon',
        html: `
            <div class="network-element device-element">
                ${deviceIconContent}
                <div class="element-label">${subType.charAt(0).toUpperCase() + subType.slice(1)}</div>
            </div>
        `,
        iconSize: [40, 40],
        iconAnchor: [20, 20]
    });

    const marker = L.marker(latlng, {
        icon: deviceIcon,
        draggable: true
    }).addTo(simulatorMap);

    const deviceId = 'device-' + Date.now();

    const device = {
        id: deviceId,
        type: subType,
        marker: marker,
        position: latlng,
        signalStrength: signalInfo.strength,
        connectedTo: signalInfo.source,
        bandwidth: signalInfo.bandwidth,
        connectionLine: null
    };

    if (signalInfo.sourcePosition) {
        device.connectionLine = L.polyline([latlng, signalInfo.sourcePosition], {
            color: signalInfo.color,
            weight: 2,
            opacity: 0.6,
            dashArray: '5, 5'
        }).addTo(simulatorMap);
    }

    networkElements.devices.push(device);

    marker.on('drag', function (e) {
        const dev = networkElements.devices.find(d => d.id === deviceId);
        if (dev) {
            dev.position = e.latlng;
            const newSignal = calculateSignalStrength(e.latlng);
            dev.signalStrength = newSignal.strength;
            dev.connectedTo = newSignal.source;
            dev.bandwidth = newSignal.bandwidth;

            if (dev.connectionLine) {
                simulatorMap.removeLayer(dev.connectionLine);
            }

            if (newSignal.sourcePosition) {
                dev.connectionLine = L.polyline([e.latlng, newSignal.sourcePosition], {
                    color: newSignal.color,
                    weight: 2,
                    opacity: 0.6,
                    dashArray: '5, 5'
                }).addTo(simulatorMap);
            }
        }
        updateStats();
    });

    marker.on('click', function () {
        if (selectedTool === 'delete') {
            deleteElement(deviceId, 'device');
        }
    });

    marker.bindPopup(`
        <b>${subType.charAt(0).toUpperCase() + subType.slice(1)}</b><br>
        Signal: ${signalInfo.strength}%<br>
        Speed: ${signalInfo.bandwidth} Mbps<br>
        Connected to: ${signalInfo.source || 'None'}
    `);
}

function placeHouseMarker(position, name) {
    const houseIcon = L.divIcon({
        className: 'custom-house-icon',
        html: `
            <div class="network-element house-element" style="border-color: #f59e0b; box-shadow: 0 0 15px rgba(245, 158, 11, 0.4);">
                <svg style="width: 24px; height: 24px; color: #f59e0b;" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                <div class="element-label" style="color: #f59e0b; font-size: 11px;">${name}</div>
            </div>
        `,
        iconSize: [50, 50],
        iconAnchor: [25, 25]
    });

    const marker = L.marker(position, { icon: houseIcon }).addTo(simulatorMap);
    marker.bindPopup(`<b>${name}</b><br>Target Coverage Area`);

    networkElements.houses.push({
        name: name,
        marker: marker,
        position: position
    });

    return marker;
}

// ==========================================
// SIGNAL CALCULATION
// ==========================================

function calculateSignalStrength(devicePosition) {
    let bestSignal = {
        strength: 0,
        source: null,
        sourcePosition: null,
        bandwidth: 0,
        color: '#ef4444'
    };

    // Check APs
    networkElements.aps.forEach(ap => {
        const distance = simulatorMap.distance(devicePosition, ap.position);
        if (distance <= ap.range) {
            const strength = Math.max(0, 100 - (distance / ap.range * 100));
            if (strength > bestSignal.strength) {
                bestSignal = {
                    strength: Math.round(strength),
                    source: 'Access Point',
                    sourcePosition: ap.position,
                    bandwidth: Math.round(ap.bandwidth * (strength / 100)),
                    color: strength > 70 ? '#10b981' : strength > 40 ? '#f59e0b' : '#ef4444'
                };
            }
        }
    });

    return bestSignal;
}

function updateDeviceConnections() {
    networkElements.devices.forEach(device => {
        const newSignal = calculateSignalStrength(device.position);
        device.signalStrength = newSignal.strength;
        device.connectedTo = newSignal.source;
        device.bandwidth = newSignal.bandwidth;

        if (device.connectionLine) {
            simulatorMap.removeLayer(device.connectionLine);
        }

        if (newSignal.sourcePosition) {
            device.connectionLine = L.polyline([device.position, newSignal.sourcePosition], {
                color: newSignal.color,
                weight: 2,
                opacity: 0.6,
                dashArray: '5, 5'
            }).addTo(simulatorMap);
        }
    });
}

// ==========================================
// STATS UPDATE
// ==========================================

function updateStats() {
    document.getElementById('stat-aps').textContent = networkElements.aps.length;
    document.getElementById('stat-devices').textContent = networkElements.devices.length;

    if (networkElements.devices.length > 0) {
        const avgSignal = Math.round(
            networkElements.devices.reduce((sum, d) => sum + d.signalStrength, 0) / networkElements.devices.length
        );
        document.getElementById('stat-signal').textContent = avgSignal + '%';

        const signalEl = document.getElementById('stat-signal');
        if (avgSignal > 70) {
            signalEl.className = 'stat-value text-emerald-400';
        } else if (avgSignal > 40) {
            signalEl.className = 'stat-value text-yellow-400';
        } else {
            signalEl.className = 'stat-value text-red-400';
        }
    } else {
        document.getElementById('stat-signal').textContent = '0%';
    }

    const coverage = calculateTotalCoverage();
    document.getElementById('stat-coverage').textContent = coverage + '%';
}

function calculateTotalCoverage() {
    if (networkElements.houses.length === 0) return 0;

    // Reset dusun house associations
    Object.keys(dusunData).forEach(key => dusunData[key].houses = []);

    const coveredHouses = networkElements.houses.filter(house => {
        // Associate house with its dusun
        for (const dusunName of Object.keys(dusunData)) {
            if (house.name.includes(dusunName)) {
                dusunData[dusunName].houses.push(house);
                break;
            }
        }

        // A house is "covered" if any AP reaches it
        const hasAP = networkElements.aps.some(ap => simulatorMap.distance(house.position, ap.position) <= ap.range);
        return hasAP;
    }).length;

    if (mappingActive) {
        updateDusunMappingUI();
    }

    return Math.round((coveredHouses / networkElements.houses.length) * 100);
}

function updateDusunMappingUI() {
    const listEl = document.getElementById('dusun-list');
    if (!listEl) return;

    listEl.innerHTML = '';

    Object.entries(dusunData).forEach(([name, data]) => {
        if (data.houses.length === 0) return;

        const coveredInDusun = data.houses.filter(h => {
            const hasAP = networkElements.aps.some(ap => simulatorMap.distance(h.position, ap.position) <= ap.range);
            return hasAP;
        }).length;

        const coverage = Math.round((coveredInDusun / data.houses.length) * 100);

        // Calculate avg signal for this dusun if mapping devices
        const devicesInDusun = networkElements.devices.filter(d => {
            return data.houses.some(h => simulatorMap.distance(d.position, h.position) < 50);
        });

        const avgSignal = devicesInDusun.length > 0
            ? Math.round(devicesInDusun.reduce((sum, d) => sum + d.signalStrength, 0) / devicesInDusun.length)
            : 0;

        const item = document.createElement('div');
        item.className = 'text-xs space-y-1';
        item.innerHTML = `
            <div class="flex justify-between items-center text-gray-300">
                <span class="font-medium">${name}</span>
                <span class="font-bold text-white">${coverage}%</span>
            </div>
            <div class="w-full bg-gray-700 h-1 rounded-full overflow-hidden">
                <div class="h-full transition-all duration-500" style="width: ${coverage}%; background-color: ${data.color}"></div>
            </div>
            ${mappingActive ? `<div class="text-[10px] text-gray-500 flex justify-between">
                <span>Signal: ${avgSignal}%</span>
                <span>Houses: ${coveredInDusun}/${data.houses.length}</span>
            </div>` : ''}
        `;
        listEl.appendChild(item);

        // Visual feedback on map: highlight house markers based on coverage
        data.houses.forEach(house => {
            const isCovered = networkElements.aps.some(ap => simulatorMap.distance(house.position, ap.position) <= ap.range);

            if (house.marker && house.marker._icon) {
                const element = house.marker._icon.querySelector('.house-element');
                if (element) {
                    if (isCovered) {
                        element.style.borderColor = data.color;
                        element.style.boxShadow = `0 0 15px ${data.color}66`;
                        element.style.background = `${data.color}33`;
                    } else {
                        element.style.borderColor = '#4b5563';
                        element.style.boxShadow = 'none';
                        element.style.background = 'rgba(75, 85, 99, 0.1)';
                    }
                }
            }
        });
    });
}

function toggleNetworkMapping() {
    mappingActive = !mappingActive;
    const btn = document.getElementById('mapping-btn');
    const panel = document.getElementById('dusun-stats');

    if (mappingActive) {
        btn.classList.add('active');
        panel.classList.remove('hidden');
        updateDusunMappingUI();
    } else {
        btn.classList.remove('active');
        panel.classList.add('hidden');
        // Reset house visuals
        networkElements.houses.forEach(house => {
            if (house.marker && house.marker._icon) {
                const element = house.marker._icon.querySelector('.house-element');
                if (element) {
                    element.style.borderColor = '#f59e0b';
                    element.style.boxShadow = '0 0 15px rgba(245, 158, 11, 0.4)';
                    element.style.background = 'rgba(245, 158, 11, 0.2)';
                }
            }
        });
    }
}

window.toggleNetworkMapping = toggleNetworkMapping;

// ==========================================
// UI INTERACTION
// ==========================================

function toggleMinimize() {
    const panel = document.getElementById('tutorial-panel');
    const btn = document.getElementById('minimize-btn');
    const isMinimized = panel.classList.toggle('minimized');

    if (isMinimized) {
        btn.textContent = '➕ Expand';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-secondary');
    } else {
        btn.textContent = '➖ Minimize';
        btn.classList.remove('btn-success');
        btn.classList.add('btn-secondary');
    }
}

// Global functions for HTML onclick
window.toggleMinimize = toggleMinimize;
window.toggleHint = toggleHint;
window.nextStep = nextStep;
window.skipTutorial = skipTutorial;
window.selectTool = selectTool;
window.clearAll = clearAll;
window.resetSimulator = resetSimulator;
window.closeCompletionModal = closeCompletionModal;
window.backToSelection = backToSelection;
window.startSandboxMode = startSandboxMode;

// ==========================================
// UTILITY FUNCTIONS
// ==========================================

function deleteElement(id, type) {
    const elements = networkElements[type + 's'];
    const index = elements.findIndex(e => e.id === id);

    if (index !== -1) {
        const element = elements[index];

        simulatorMap.removeLayer(element.marker);
        if (element.coverage) simulatorMap.removeLayer(element.coverage);
        if (element.connectionLine) simulatorMap.removeLayer(element.connectionLine);

        elements.splice(index, 1);
        updateStats();
    }
}

function clearAll() {
    [...networkElements.aps, ...networkElements.devices, ...networkElements.houses].forEach(element => {
        simulatorMap.removeLayer(element.marker);
        if (element.coverage) simulatorMap.removeLayer(element.coverage);
        if (element.connectionLine) simulatorMap.removeLayer(element.connectionLine);
    });

    networkElements = { aps: [], devices: [], houses: [] };
    updateStats();
}

function resetSimulator() {
    if (confirm('Reset simulator? This will clear all elements.')) {
        clearAll();
        selectedTool = null;
        document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('active'));
    }
}

function toggleHint() {
    const hintContent = document.getElementById('hint-content');
    hintContent.classList.toggle('hidden');
}

function showVisualHint(step) {
    const hintArrow = document.getElementById('hint-arrow');

    if (step.highlightElement) {
        const element = document.querySelector(step.highlightElement);
        if (element) {
            const rect = element.getBoundingClientRect();
            hintArrow.style.left = rect.left + (rect.width / 2) - 24 + 'px';
            hintArrow.style.top = (rect.top - 60) + 'px';
            hintArrow.classList.remove('hidden');
            element.classList.add('pulse-highlight');
        }
    } else {
        hintArrow.classList.add('hidden');
        document.querySelectorAll('.pulse-highlight').forEach(el => {
            el.classList.remove('pulse-highlight');
        });
    }
}

function playSuccessSound() {
    // Simple beep sound (optional)
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();

    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);

    oscillator.frequency.value = 800;
    oscillator.type = 'sine';

    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.1);

    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.1);
}

function showConfetti() {
    for (let i = 0; i < 50; i++) {
        setTimeout(() => createConfettiPiece(), i * 30);
    }
}

function createConfettiPiece() {
    const confetti = document.createElement('div');
    confetti.style.position = 'fixed';
    confetti.style.width = '10px';
    confetti.style.height = '10px';
    confetti.style.left = Math.random() * 100 + '%';
    confetti.style.top = '-10px';
    confetti.style.backgroundColor = ['#10b981', '#3b82f6', '#f59e0b', '#ec4899'][Math.floor(Math.random() * 4)];
    confetti.style.zIndex = '10001';
    confetti.style.animation = 'confetti-fall 3s linear';

    document.body.appendChild(confetti);

    setTimeout(() => confetti.remove(), 3000);
}

// Add confetti animation
const style = document.createElement('style');
style.textContent = `
    @keyframes confetti-fall {
        to {
            transform: translateY(100vh) rotate(360deg);
            opacity: 0;
        }
    }
    @keyframes celebration-bounce {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }
`;
document.head.appendChild(style);
