<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $item->software->name ?? 'Software Details' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">
                {{ $item->software->name ?? 'Software' }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="border-l-4 border-blue-600 pl-4">
                    <p class="text-gray-600 text-sm">Vendor</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->vendor->name ?? 'N/A' }}</p>
                </div>
                <div class="border-l-4 border-blue-600 pl-4">
                    <p class="text-gray-600 text-sm">Location</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->location->name ?? 'N/A' }}</p>
                </div>
                <div class="border-l-4 border-green-600 pl-4">
                    <p class="text-gray-600 text-sm">Quantity</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->quantity ?? 0 }}</p>
                </div>
                <div class="border-l-4 border-green-600 pl-4">
                    <p class="text-gray-600 text-sm">Unit Cost</p>
                    <p class="text-xl font-bold text-gray-900">{{ $item->currency }} {{ number_format($item->unit_cost ?? 0, 2) }}</p>
                </div>
            </div>

            <!-- License Key (Full - For Auth Users Only) -->
            <div class="bg-yellow-50 border-l-4 border-yellow-600 p-4 rounded mb-8">
                <p class="text-yellow-800 text-sm font-semibold">⚠️ Sensitive Information</p>
                <p class="text-gray-700 font-mono mt-2">
                    <strong>Full License Key:</strong> {{ $item->license_key ?? 'N/A' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="border-l-4 border-purple-600 pl-4">
                    <p class="text-gray-600 text-sm">Purchase Date</p>
                    <p class="text-gray-900">{{ $item->purchase_date ? $item->purchase_date->format('Y-m-d') : 'N/A' }}</p>
                </div>
                <div class="border-l-4 border-purple-600 pl-4">
                    <p class="text-gray-600 text-sm">Renewal Date</p>
                    <p class="text-gray-900">{{ $item->renewal_date ? $item->renewal_date->format('Y-m-d') : 'N/A' }}</p>
                </div>
            </div>

            <div class="mb-8">
                <p class="text-gray-600 text-sm font-semibold mb-2">Status</p>
                @if($item->status === 'active')
                    <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full font-semibold">
                        ✓ Active
                    </span>
                @else
                    <span class="inline-block bg-red-100 text-red-800 px-4 py-2 rounded-full font-semibold">
                        ✗ Inactive
                    </span>
                @endif
            </div>

            @if($item->remark)
                <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-8">
                    <p class="text-blue-800"><strong>Remarks:</strong> {{ $item->remark }}</p>
                </div>
            @endif

            <div class="text-center">
                <a href="javascript:history.back()" class="text-blue-600 hover:text-blue-800 font-semibold">
                    ← Back
                </a>
            </div>
        </div>
    </div>
</body>
</html>