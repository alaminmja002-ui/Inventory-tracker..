<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory Tracker - Hardware & Software</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen',
                'Ubuntu', 'Cantarell', 'Fira Sans', 'Droid Sans', 'Helvetica Neue',
                sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-blue-600">📦 Inventory Tracker</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold transition">
                        🔐 Sign In
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Landing Page Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Welcome to Inventory Tracker</h2>
            <p class="text-xl text-gray-600">View our comprehensive hardware and software inventory</p>
        </div>

        <!-- Inventory Categories -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <!-- Hardware Category -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-r from-blue-500 to-blue-700 p-8 text-white">
                    <h3 class="text-3xl font-bold mb-2">💻 Hardware</h3>
                    <p class="text-blue-100">Servers, CPUs, Cameras, and other physical devices</p>
                </div>
                <div class="p-8">
                    <div class="space-y-4 mb-6">
                        <p class="text-gray-700 font-semibold">Track all your hardware inventory including:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-2">
                            <li>Servers and Workstations</li>
                            <li>Serial Numbers & Models</li>
                            <li>Warranty Information</li>
                            <li>Location & Ownership</li>
                            <li>Life Span & Performance Limits</li>
                        </ul>
                    </div>
                    <a href="{{ route('inventory.public', 'hardware') }}" 
                       class="inline-block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                        View Hardware Inventory →
                    </a>
                </div>
            </div>

            <!-- Software Category -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="bg-gradient-to-r from-green-500 to-green-700 p-8 text-white">
                    <h3 class="text-3xl font-bold mb-2">📜 Software</h3>
                    <p class="text-green-100">Licenses, subscriptions, and software assets</p>
                </div>
                <div class="p-8">
                    <div class="space-y-4 mb-6">
                        <p class="text-gray-700 font-semibold">Monitor your software licenses and subscriptions:</p>
                        <ul class="list-disc list-inside text-gray-600 space-y-2">
                            <li>License Keys & Activation</li>
                            <li>Expiry Dates & Renewals</li>
                            <li>Vendor Information</li>
                            <li>Support & AMC Validity</li>
                            <li>Cost Tracking</li>
                        </ul>
                    </div>
                    <a href="{{ route('inventory.public', 'software') }}" 
                       class="inline-block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                        View Software Inventory →
                    </a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-blue-50 rounded-lg p-8 mb-12">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">✨ Key Features</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="text-blue-600 text-3xl">📊</div>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 text-lg">Visual Analytics</h4>
                        <p class="text-gray-600 text-sm">Bar charts and analytics for inventory items</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="text-blue-600 text-3xl">🔔</div>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 text-lg">Expiry Alerts</h4>
                        <p class="text-gray-600 text-sm">Track warranty and support expiration dates</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="text-blue-600 text-3xl">⏱️</div>
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-gray-900 text-lg">Life Span Tracking</h4>
                        <p class="text-gray-600 text-sm">Monitor device optimal performance limits</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg p-12 text-white mb-12">
            <h3 class="text-3xl font-bold mb-4">Ready to Manage Your Inventory?</h3>
            <p class="mb-8 text-blue-100 text-lg">Sign in to access detailed inventory management features</p>
            <a href="{{ route('login') }}" 
               class="inline-block bg-white text-blue-600 font-bold py-3 px-8 rounded-lg hover:bg-blue-50 transition transform hover:scale-105">
                Sign In Now
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; 2026 Inventory Tracker. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>