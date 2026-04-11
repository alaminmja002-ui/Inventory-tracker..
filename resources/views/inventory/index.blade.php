@extends('layouts.app')

@section('title', 'Software Inventory - Software License Tracker')

@section('content')
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-boxes"></i> Software Inventory
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Manage all software licenses and installations</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('inventory.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus-circle"></i> Add Software
            </a>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('inventory.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Search Software</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by name..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filter by Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expiring_soon" {{ request('status') == 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list-ul"></i> All Software Licenses
                <span class="badge bg-primary ms-2">{{ $inventories->total() }} Total</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Software</th>
                            <th style="width: 15%;">Location</th>
                            <th style="width: 15%;">Vendor</th>
                            <th style="width: 10%;">Qty</th>
                            <th style="width: 15%;">Renewal Date</th>
                            <th style="width: 10%;">Days Left</th>
                            <th style="width: 10%;">Status</th>
                            <th style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventories as $inv)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $inv->software->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-building"></i> {{ $inv->software->oem ?? 'N/A' }}
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: #e0e7ff; color: #4f46e5;">
                                        {{ $inv->location->name }}
                                    </span>
                                </td>
                                <td>
                                    <small>{{ $inv->vendor->name }}</small>
                                </td>
                                <td>
                                    <strong>{{ $inv->quantity }}</strong>
                                </td>
                                <td>
                                    {{ $inv->renewal_date->format('M d, Y') }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $inv->renewal_date->diffForHumans() }}
                                    </small>
                                </td>
                                <td>
                                    @php
                                        $daysRemaining = $inv->getDaysRemainingAttribute();
                                        $isExpired = $inv->isExpired();
                                    @endphp
                                    @if($isExpired)
                                        <span class="badge status-expired">
                                            <i class="fas fa-times-circle"></i> Expired
                                        </span>
                                    @elseif($daysRemaining <= 7)
                                        <span class="badge status-expired">
                                            <i class="fas fa-fire"></i> {{ $daysRemaining }} days
                                        </span>
                                    @elseif($daysRemaining <= 30)
                                        <span class="badge status-expiring">
                                            <i class="fas fa-exclamation-triangle"></i> {{ $daysRemaining }} days
                                        </span>
                                    @else
                                        <span class="badge status-active">
                                            <i class="fas fa-check-circle"></i> {{ $daysRemaining }} days
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge" 
                                        @if($inv->status == 'active')
                                            style="background-color: #d1fae5; color: #065f46;"
                                        @elseif($inv->status == 'expiring_soon')
                                            style="background-color: #fef3c7; color: #78350f;"
                                        @elseif($inv->status == 'expired')
                                            style="background-color: #fee2e2; color: #7f1d1d;"
                                        @else
                                            style="background-color: #e5e7eb; color: #374151;"
                                        @endif
                                    >
                                        {{ ucfirst(str_replace('_', ' ', $inv->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('inventory.edit', $inv->id) }}" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('inventory.destroy', $inv->id) }}" 
                                              method="POST" 
                                              style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this software license?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div style="color: #9ca3af;">
                                        <i class="fas fa-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-3">No software inventory found</p>
                                        <a href="{{ route('inventory.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add First Software
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $inventories->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection