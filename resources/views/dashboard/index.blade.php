@extends('layouts.app')

@section('title', 'Dashboard - Software License Tracker')

@section('content')
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0" style="color: white; font-weight: 700;">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Monitor your software licenses and renewal dates</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon" style="color: var(--primary-color);">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="stat-label">Total Software</div>
                <div class="stat-value">{{ $totalSoftware }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon active-glow" style="color: var(--success-color);">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-label">Active</div>
                <div class="stat-value">{{ $activeSoftware }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-pulse-slow" style="color: var(--warning-color);">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-label">Expiring Soon (≤30 days)</div>
                <div class="stat-value">{{ $expiringSoon }}</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon icon-pulse-fast" style="color: var(--danger-color);">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-label">Expired</div>
                <div class="stat-value">{{ $expired }}</div>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="row">
        <!-- Left Column: Critical Alerts -->
        <div class="col-lg-8 mb-4">
            <!-- Expiring in Next 30 Days -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clock"></i> Expiring in Next 30 Days
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($expiringNext30Days->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Software</th>
                                        <th>Location</th>
                                        <th>Renewal Date</th>
                                        <th>Days Left</th>
                                        @if(auth()->user()->isAdmin())
                                            <th>Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expiringNext30Days->take(10) as $inv)
                                        <tr>
                                            <td>
                                                <strong>{{ $inv->software->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $inv->software->oem ?? 'N/A' }}</small>
                                            </td>
                                            <td>{{ $inv->location->name }}</td>
                                            <td>{{ $inv->renewal_date->format('M d, Y') }}</td>
                                            <td>
                                                @if($inv->days_remaining <= 7)
                                                    <span class="badge status-expired"><i class="fas fa-exclamation-circle icon-pulse-fast"></i> {{ $inv->days_remaining }} days</span>
                                                @elseif($inv->days_remaining <= 14)
                                                    <span class="badge status-expiring"><i class="fas fa-hourglass-end icon-pulse-slow"></i> {{ $inv->days_remaining }} days</span>
                                                @else
                                                    <span class="badge" style="background-color: #fcd34d; color: #78350f;"><i class="fas fa-calendar-alt"></i> {{ $inv->days_remaining }} days</span>
                                                @endif
                                            </td>
                                            @if(auth()->user()->isAdmin())
                                                <td>
                                                    <a href="{{ route('inventory.edit', $inv->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-check-circle" style="font-size: 2rem; color: var(--success-color);"></i>
                            <p class="mt-2">No software expiring in the next 30 days</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- All Software Inventory -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> All Software Inventory
                    </h5>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('inventory.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Add Software
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Software</th>
                                    <th>Location</th>
                                    <th>Vendor</th>
                                    <th>Quantity</th>
                                    <th>Renewal Date</th>
                                    <th>Status</th>
                                    @if(auth()->user()->isAdmin())
                                        <th>Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inventories->take(15) as $inv)
                                    <tr>
                                        <td>
                                            <strong>{{ $inv->software->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $inv->software->oem ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge" style="background-color: #e0e7ff; color: var(--primary-color);">
                                                {{ $inv->location->name }}
                                            </span>
                                        </td>
                                        <td>{{ $inv->vendor->name }}</td>
                                        <td>{{ $inv->quantity }}</td>
                                        <td>{{ $inv->renewal_date->format('M d, Y') }}</td>
                                        <td>
                                            @if($inv->is_expired)
                                                <span class="badge status-expired"><i class="fas fa-times-circle icon-pulse-fast"></i> Expired</span>
                                            @elseif($inv->is_expiring_soon)
                                                <span class="badge status-expiring"><i class="fas fa-exclamation-triangle icon-pulse-slow"></i> Expiring Soon</span>
                                            @else
                                                <span class="badge status-active"><i class="fas fa-check-circle active-glow-badge"></i> Active</span>
                                            @endif
                                        </td>
                                        @if(auth()->user()->isAdmin())
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('inventory.edit', $inv->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" action="{{ route('inventory.destroy', $inv->id) }}" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->isAdmin() ? '7' : '6' }}" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox" style="font-size: 2rem;"></i>
                                            <p class="mt-2">No software inventory found</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Summary -->
        <div class="col-lg-4">
            <!-- By Location -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> By Location</h5>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('locations.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-cog"></i>
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @forelse($locations as $location)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>{{ $location->name }}</span>
                            <span class="badge bg-primary">{{ $location->software_inventories_count }}</span>
                        </div>
                    @empty
                        <p class="text-muted text-center">No locations found</p>
                    @endforelse
                </div>
            </div>

            <!-- By Vendor -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-tie"></i> By Vendor</h5>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('vendors.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-cog"></i>
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @forelse($vendors as $vendor)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span>{{ $vendor->name }}</span>
                            <span class="badge bg-secondary">{{ $vendor->software_inventories_count }}</span>
                        </div>
                    @empty
                        <p class="text-muted text-center">No vendors found</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions - Only for Admin -->
            @if(auth()->user()->isAdmin())
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('inventory.create') }}" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-plus"></i> Add Software
                        </a>
                        <a href="{{ route('vendors.create') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-user-plus"></i> Add Vendor
                        </a>
                        <a href="{{ route('locations.create') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-map-pin"></i> Add Location
                        </a>
                        <a href="{{ route('reports.expiring') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-file-pdf"></i> Generate Report
                        </a>
                    </div>
                </div>
            @else
                <!-- User View - Reports Only -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-file-pdf"></i> Reports</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">View and download reports about your software licenses.</p>
                        <a href="{{ route('reports.expiring') }}" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-file-pdf"></i> Expiring Software
                        </a>
                        <a href="{{ route('reports.all-software') }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-file-pdf"></i> All Software
                        </a>
                        <a href="{{ route('reports.vendor') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-file-pdf"></i> Vendor Report
                        </a>
                    </div>
                </div>
            @endif

            <!-- Account Info Card -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-circle"></i> Your Account</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    <p>
                        <strong>Role:</strong> 
                        @if(auth()->user()->isAdmin())
                            <span class="badge bg-warning text-dark">Administrator</span>
                        @else
                            <span class="badge bg-info">Regular User</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Stats Section -->
    @if(auth()->user()->isAdmin())
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Admin Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <h6 class="text-muted"><i class="fas fa-users" style="color: #4f46e5;"></i> Total Users</h6>
                                <h3 style="color: var(--primary-color);">
                                    @php
                                        $totalUsers = \App\Models\User::count();
                                    @endphp
                                    {{ $totalUsers }}
                                </h3>
                                <a href="{{ route('users.index') }}" class="btn btn-sm btn-primary mt-2" style="font-size: 0.85rem;">
                                    <i class="fas fa-users-cog"></i> Manage Users
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h6 class="text-muted"><i class="fas fa-store" style="color: #10b981;"></i> Total Vendors</h6>
                                <h3 style="color: #10b981;">
                                    @php
                                        $totalVendors = \App\Models\Vendor::count();
                                    @endphp
                                    {{ $totalVendors }}
                                </h3>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h6 class="text-muted"><i class="fas fa-map-marker-alt" style="color: #f59e0b;"></i> Total Locations</h6>
                                <h3 style="color: #f59e0b;">
                                    @php
                                        $totalLocations = \App\Models\Location::count();
                                    @endphp
                                    {{ $totalLocations }}
                                </h3>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h6 class="text-muted"><i class="fas fa-bell" style="color: #ef4444;"></i> Critical Alerts</h6>
                                <h3 style="color: var(--danger-color);">
                                    @php
                                        $criticalAlerts = \App\Models\SoftwareInventory::where('renewal_date', '<=', now()->addDays(7))->count();
                                    @endphp
                                    {{ $criticalAlerts }}
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        /* ===== ICON ANIMATIONS ===== */
        
        /* Active - Glowing circular green */
        .active-glow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.15);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
            animation: glow-active 2s ease-in-out infinite;
        }

        .active-glow-badge {
            animation: glow-active 2s ease-in-out infinite;
        }

        @keyframes glow-active {
            0%, 100% {
                box-shadow: 0 0 10px rgba(16, 185, 129, 0.4), inset 0 0 10px rgba(16, 185, 129, 0.2);
            }
            50% {
                box-shadow: 0 0 20px rgba(16, 185, 129, 0.7), inset 0 0 15px rgba(16, 185, 129, 0.3);
            }
        }

        /* Expiring Soon - Slow blink */
        .icon-pulse-slow {
            animation: pulse-slow 2.5s ease-in-out infinite;
        }

        @keyframes pulse-slow {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.4;
            }
        }

        /* Expired - Fast blink */
        .icon-pulse-fast {
            animation: pulse-fast 0.8s ease-in-out infinite;
        }

        @keyframes pulse-fast {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.3;
            }
        }

        /* Badge styling */
        .status-active {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status-expiring {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .status-expired {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 6px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
    </style>
@endsection