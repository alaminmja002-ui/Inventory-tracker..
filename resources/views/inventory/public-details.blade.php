<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $item->name ?? $item->hardware }} - Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('landing') }}" class="text-2xl font-bold text-blue-600">
                        📦 Inventory Tracker
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        🔐 Sign In
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Item Info Card -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $item->name ?? $item->hardware ?? 'N/A' }}
                    </h2>
                    <p class="text-gray-600 mt-2">{{ $item->infra ?? 'N/A' }}</p>
                </div>
                @if($isWithinLifespan)
                    <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full font-semibold whitespace-nowrap">
                        ✓ Active
                    </span>
                @else
                    <span class="bg-red-100 text-red-800 px-4 py-2 rounded-full font-semibold whitespace-nowrap">
                        ⚠ Expired
                    </span>
                @endif
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border-l-4 border-blue-600 pl-4">
                    <p class="text-gray-600 text-sm">Serial Number</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->serial_number ?? 'N/A' }}</p>
                </div>
                <div class="border-l-4 border-blue-600 pl-4">
                    <p class="text-gray-600 text-sm">Quantity</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->quantity ?? 0 }}</p>
                </div>
                <div class="border-l-4 border-green-600 pl-4">
                    <p class="text-gray-600 text-sm">Available in Stock</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->available_in_stock ?? 0 }}</p>
                </div>
                <div class="border-l-4 border-green-600 pl-4">
                    <p class="text-gray-600 text-sm">Location</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->location ?? 'N/A' }}</p>
                </div>
                <div class="border-l-4 border-purple-600 pl-4">
                    <p class="text-gray-600 text-sm">OEM / Vendor</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->oem ?? $item->vendor ?? 'N/A' }}</p>
                </div>
                <div class="border-l-4 border-red-600 pl-4">
                    <p class="text-gray-600 text-sm">Life Span</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->life_span ?? 'N/A' }}</p>
                </div>
            </div>

            @if($item->support_amc_valid_upto)
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded">
                    <p class="text-yellow-800">
                        <strong>Support/AMC Valid Until:</strong> {{ $item->support_amc_valid_upto }}
                    </p>
                </div>
            @endif

            @if($item->warranty_upto)
                <div class="mt-3 p-4 bg-blue-50 border border-blue-200 rounded">
                    <p class="text-blue-800">
                        <strong>Warranty/Guarantee Until:</strong> {{ $item->warranty_upto }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Bar Chart Section -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">📊 Inventory Chart</h3>
            <div class="relative h-80">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>

        <!-- Additional Information -->
        @if($item->comments)
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Comments</h3>
                <p class="text-gray-700">{{ $item->comments }}</p>
            </div>
        @endif

        <!-- Navigation -->
        <div class="flex justify-between mb-8">
            <a href="javascript:history.back()" class="text-blue-600 hover:text-blue-800 font-semibold">
                ← Back
            </a>
            <a href="{{ route('landing') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                Home →
            </a>
        </div>
    </div>

    <!-- Chart Script -->
    <script>
        const ctx = document.getElementById('inventoryChart').getContext('2d');
        const chartData = {!! $chartData !!};
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Count',
                    data: chartData.data,
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                    ],
                    borderColor: [
                        'rgba(59, 130, 246, 1)',
                        'rgba(34, 197, 94, 1)',
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>