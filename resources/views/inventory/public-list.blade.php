<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ucfirst($type) }} Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <style>
        @keyframes pulse-alarm {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
            }
        }

        @keyframes warning-pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(234, 179, 8, 0.7);
            }
            50% {
                box-shadow: 0 0 0 8px rgba(234, 179, 8, 0);
            }
        }

        .expired-alarm {
            animation: pulse-alarm 2s infinite;
        }

        .warning-alarm {
            animation: warning-pulse 2s infinite;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .gradient-text {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50 border-b-4 border-blue-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('landing') }}" class="text-3xl font-bold gradient-text">
                        📦 Inventory Tracker
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition transform hover:scale-105">
                        🔐 Sign In
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-5xl font-bold text-gray-900 mb-2">
                📍 {{ ucfirst($type) }} Inventory Dashboard
            </h2>
            <p class="text-gray-600 text-lg">Total Items: <span class="font-bold text-blue-600">{{ $allItems->count() }}</span></p>
        </div>

        <!-- Chart Section -->
        <div class="mb-12 bg-white rounded-2xl shadow-2xl p-8 border-t-4 border-blue-600 fade-in">
            <!-- Location Tabs -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">📊 Analytics Dashboard</h3>
                <div class="flex space-x-2 mb-6 border-b-2 border-gray-200 overflow-x-auto pb-2">
                    @foreach($groupedByLocation as $location => $locationItems)
                        <button onclick="switchLocationChart('{{ $location }}'); filterByLocation('{{ $location }}')" 
                                class="location-tab px-6 py-3 whitespace-nowrap text-gray-600 hover:text-blue-600 rounded-lg transition {{ $loop->first ? 'bg-blue-100 border-b-4 border-blue-600 text-blue-600 font-bold' : 'hover:bg-gray-100' }}"
                                data-location="{{ $location }}">
                            📍 {{ $location ?? 'Unassigned' }} ({{ $locationItems->count() }})
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Charts Container -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Expiry Status Pie Chart -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <span class="text-2xl mr-2">⏱️</span> Expiry Status Distribution
                    </h3>
                    <div class="relative h-80 bg-white rounded-lg p-4 border border-blue-100">
                        <canvas id="expiryChart"></canvas>
                    </div>
                </div>

                <!-- Items by Expiry Level Chart -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <span class="text-2xl mr-2">📈</span> Expiry Level by Item
                    </h3>
                    <div class="relative h-80 bg-white rounded-lg p-4 border border-green-100">
                        <canvas id="typeChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-6 border-2 border-red-300 expired-alarm">
                    <p class="text-red-700 text-sm font-bold uppercase tracking-wide">⚠️ EXPIRED</p>
                    <p class="text-4xl font-bold text-red-900 mt-2" id="stat-expired">0</p>
                    <p class="text-red-600 text-xs mt-1">Requires Immediate Action</p>
                </div>
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl p-6 border-2 border-yellow-300 warning-alarm">
                    <p class="text-yellow-700 text-sm font-bold uppercase tracking-wide">🔔 SOON TO EXPIRE</p>
                    <p class="text-4xl font-bold text-yellow-900 mt-2" id="stat-soon">0</p>
                    <p class="text-yellow-600 text-xs mt-1">Within 30 Days</p>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border-2 border-green-300">
                    <p class="text-green-700 text-sm font-bold uppercase tracking-wide">✓ GOOD LIFETIME</p>
                    <p class="text-4xl font-bold text-green-900 mt-2" id="stat-good">0</p>
                    <p class="text-green-600 text-xs mt-1">More than 30 Days</p>
                </div>
            </div>
        </div>

        <!-- Summary by Location -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-2xl p-8 text-white mb-8 fade-in">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-blue-100 text-sm font-semibold">Total Items in Location</p>
                    <p class="text-4xl font-bold mt-2" id="location-total">0</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm font-semibold">Selected Location</p>
                    <p class="text-2xl font-bold mt-2" id="location-name">{{ $groupedByLocation->keys()->first() ?? 'All' }}</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm font-semibold">Items Per Page</p>
                    <p class="text-4xl font-bold mt-2">20</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm font-semibold">Showing</p>
                    <p class="text-2xl font-bold mt-2" id="showing-count">0</p>
                </div>
            </div>
        </div>

        <!-- Items List with Pagination -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 border-t-4 border-green-600 fade-in">
            <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                <h3 class="text-2xl font-bold text-gray-900 flex items-center">
                    <span class="text-3xl mr-3">📋</span> Inventory Items
                </h3>
            </div>

            <!-- Search Box -->
            <div class="mb-6">
                <input type="text" id="searchInput" placeholder="🔍 Search by model, serial, vendor..." 
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-600 focus:outline-none transition"
                       onkeyup="filterCards()">
            </div>
            
            @if($allItems->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8" id="itemsGrid">
                    @foreach($allItems as $item)
                        <div class="item-card rounded-xl border-2 p-5 hover:shadow-xl transition transform hover:-translate-y-1 fade-in
                            @if($item->expiry_status === 'expired')
                                bg-gradient-to-br from-red-50 to-red-100 border-red-400 expired-alarm
                            @elseif($item->expiry_status === 'soon_to_expire')
                                bg-gradient-to-br from-yellow-50 to-yellow-100 border-yellow-400 warning-alarm
                            @else
                                bg-gradient-to-br from-green-50 to-green-100 border-green-400
                            @endif
                        " data-search="{{ strtolower($type === 'hardware' ? ($item->hardware ?? '') . ' ' . ($item->model ?? '') . ' ' . ($item->serial_number ?? '') . ' ' . ($item->oem ?? '') : ($item->software->name ?? '') . ' ' . ($item->vendor->name ?? '')) }}"
                           data-location="{{ $type === 'hardware' ? ($item->location ?? '') : ($item->location->name ?? '') }}">
                            <!-- Item Title -->
                            <h4 class="font-bold text-gray-900 mb-3 text-lg truncate">
                                @if($type === 'hardware')
                                    {{ $item->hardware ?? 'N/A' }}
                                @else
                                    {{ $item->software->name ?? 'N/A' }}
                                @endif
                            </h4>
                            
                            <!-- Item Details -->
                            <div class="space-y-2 text-sm mb-4 bg-white bg-opacity-60 rounded-lg p-3">
                                @if($type === 'hardware')
                                    <p><span class="font-semibold text-gray-700">Model:</span> <span class="text-gray-600">{{ $item->model ?? 'N/A' }}</span></p>
                                    <p><span class="font-semibold text-gray-700">Serial:</span> <span class="font-mono text-gray-600 text-xs">{{ $item->serial_number ?? 'N/A' }}</span></p>
                                    <p><span class="font-semibold text-gray-700">OEM:</span> <span class="text-gray-600">{{ $item->oem ?? 'N/A' }}</span></p>
                                    <p><span class="font-semibold text-gray-700">Location:</span> <span class="text-gray-600 font-bold">📍 {{ $item->location ?? 'N/A' }}</span></p>
                                    @if($item->life_span)
                                        <p><span class="font-semibold text-gray-700">Life Span:</span> <span class="text-gray-600">{{ \Carbon\Carbon::parse($item->life_span)->format('Y-m-d') }}</span></p>
                                    @endif
                                @else
                                    <p><span class="font-semibold text-gray-700">Vendor:</span> <span class="text-gray-600">{{ $item->vendor->name ?? 'N/A' }}</span></p>
                                    <p><span class="font-semibold text-gray-700">License:</span> <span class="font-mono text-gray-600 text-xs">{{ $item->masked_license_key }}</span></p>
                                    <p><span class="font-semibold text-gray-700">Cost:</span> <span class="text-gray-600">{{ $item->currency ?? 'USD' }} {{ number_format($item->unit_cost ?? 0, 2) }}</span></p>
                                    @if($item->renewal_date)
                                        <p><span class="font-semibold text-gray-700">Renewal:</span> <span class="text-gray-600">{{ \Carbon\Carbon::parse($item->renewal_date)->format('Y-m-d') }}</span></p>
                                    @endif
                                    <p><span class="font-semibold text-gray-700">Location:</span> <span class="text-gray-600 font-bold">📍 {{ $item->location->name ?? 'Unassigned' }}</span></p>
                                @endif
                            </div>

                            <!-- Expiry Status Badge -->
                            <div class="mt-3 pt-3 border-t-2">
                                @if($item->expiry_status === 'expired')
                                    <div class="flex items-center justify-between">
                                        <span class="inline-block bg-red-200 text-red-900 px-3 py-2 rounded-lg text-xs font-bold">⚠️ EXPIRED</span>
                                        <span class="text-xs font-semibold text-red-700">{{ abs($item->days_remaining) }}d ago</span>
                                    </div>
                                @elseif($item->expiry_status === 'soon_to_expire')
                                    <div class="flex items-center justify-between">
                                        <span class="inline-block bg-yellow-200 text-yellow-900 px-3 py-2 rounded-lg text-xs font-bold">🔔 URGENT</span>
                                        <span class="text-xs font-semibold text-yellow-700">{{ $item->days_remaining }}d left</span>
                                    </div>
                                @elseif($item->expiry_status === 'good_lifetime')
                                    <div class="flex items-center justify-between">
                                        <span class="inline-block bg-green-200 text-green-900 px-3 py-2 rounded-lg text-xs font-bold">✓ GOOD</span>
                                        <span class="text-xs font-semibold text-green-700">{{ $item->days_remaining }}d left</span>
                                    </div>
                                @else
                                    <span class="inline-block bg-blue-200 text-blue-900 px-3 py-2 rounded-lg text-xs font-bold">✓ ACTIVE</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Advanced Pagination Info -->
                <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-6 mb-6 border-2 border-gray-200">
                    <div class="flex justify-between items-center flex-wrap gap-4">
                        <div>
                            <p class="text-gray-600 text-sm">
                                Showing <span class="font-bold text-blue-600" id="visible-items">0</span> items
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-2 border-yellow-300 rounded-xl p-8 text-center">
                    <p class="text-yellow-800 font-semibold text-lg">📭 No {{ $type }} inventory items found.</p>
                </div>
            @endif
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('landing') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-lg inline-flex items-center group">
                <span class="group-hover:-translate-x-1 transition">←</span> Back to Categories
            </a>
        </div>
    </div>

    <script>
        let currentLocation = '{{ $groupedByLocation->keys()->first() }}';
        let expiryChart = null;
        let typeChart = null;
        let allItemsData = {
            @foreach($groupedByLocation as $location => $locationItems)
                '{{ $location }}': {{ $locationItems->count() }},
            @endforeach
        };

        function switchLocationChart(location) {
            currentLocation = location;
            
            // Update active tab
            document.querySelectorAll('.location-tab').forEach(tab => {
                tab.classList.remove('bg-blue-100', 'border-b-4', 'border-blue-600', 'text-blue-600', 'font-bold');
                tab.classList.add('hover:bg-gray-100', 'text-gray-600');
            });
            document.querySelector(`[data-location="${location}"]`).classList.add('bg-blue-100', 'border-b-4', 'border-blue-600', 'text-blue-600', 'font-bold');

            loadCharts(location);
            updateLocationTotal(location);
        }

        function filterByLocation(location) {
            currentLocation = location;
            const cards = document.querySelectorAll('.item-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardLocation = card.getAttribute('data-location');
                if (cardLocation === location) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Update location name and count
            document.getElementById('location-name').textContent = location || 'All';
            document.getElementById('location-total').textContent = allItemsData[location] || 0;
            document.getElementById('showing-count').textContent = visibleCount;
            document.getElementById('visible-items').textContent = visibleCount;

            // Clear search input when switching location
            document.getElementById('searchInput').value = '';
        }

        function updateLocationTotal(location) {
            document.getElementById('location-total').textContent = allItemsData[location] || 0;
            document.getElementById('location-name').textContent = location || 'All';
        }

        function filterCards() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.item-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const searchText = card.getAttribute('data-search');
                const cardLocation = card.getAttribute('data-location');
                
                // Check both search and location filter
                if (searchText.includes(searchInput) && cardLocation === currentLocation) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('visible-items').textContent = visibleCount;
            document.getElementById('showing-count').textContent = visibleCount;
        }

        function loadCharts(location) {
            const type = '{{ $type }}';
            const encodedLocation = encodeURIComponent(location);
            const apiUrl = `/api/inventory-chart/${type}/${encodedLocation}`;

            console.log('Loading charts for:', location);

            fetch(apiUrl)
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    console.log('Chart data:', data);

                    // Update stats
                    document.getElementById('stat-expired').textContent = data.expired || 0;
                    document.getElementById('stat-soon').textContent = data.soon_to_expire || 0;
                    document.getElementById('stat-good').textContent = data.good_lifetime || 0;

                    // Expiry Status Chart
                    if (expiryChart) expiryChart.destroy();
                    const expiryCtx = document.getElementById('expiryChart').getContext('2d');
                    expiryChart = new Chart(expiryCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['⚠️ Expired', '🔔 Soon to Expire', '✓ Good Lifetime'],
                            datasets: [{
                                data: [data.expired || 0, data.soon_to_expire || 0, data.good_lifetime || 0],
                                backgroundColor: [
                                    'rgba(239, 68, 68, 0.9)',
                                    'rgba(234, 179, 8, 0.9)',
                                    'rgba(34, 197, 94, 0.9)',
                                ],
                                borderColor: [
                                    'rgba(220, 38, 38, 1)',
                                    'rgba(202, 138, 4, 1)',
                                    'rgba(22, 163, 74, 1)',
                                ],
                                borderWidth: 3,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { 
                                    position: 'bottom',
                                    labels: { font: { size: 13, weight: 'bold' }, padding: 15 }
                                }
                            }
                        }
                    });

                    // Items by Expiry Level Chart
                    if (data.types && data.types.length > 0) {
                        if (typeChart) typeChart.destroy();
                        const typeCtx = document.getElementById('typeChart').getContext('2d');
                        
                        const itemColors = data.types.map((_, idx) => {
                            return 'rgba(59, 130, 246, 0.8)';
                        });

                        typeChart = new Chart(typeCtx, {
                            type: 'bar',
                            data: {
                                labels: data.types.map(t => t.length > 25 ? t.substring(0, 22) + '...' : t),
                                datasets: [{
                                    label: 'Count',
                                    data: data.items_by_type,
                                    backgroundColor: itemColors,
                                    borderColor: 'rgba(59, 130, 246, 1)',
                                    borderWidth: 2,
                                    borderRadius: 8,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                indexAxis: data.types.length > 5 ? 'y' : 'x',
                                plugins: { 
                                    legend: { display: true, labels: { font: { weight: 'bold' } } }
                                },
                                scales: { 
                                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                                }
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading chart data: ' + error.message);
                });
        }

        // Load initial charts and filter
        window.addEventListener('load', () => {
            loadCharts(currentLocation);
            filterByLocation(currentLocation);
        });
    </script>
</body>
</html>