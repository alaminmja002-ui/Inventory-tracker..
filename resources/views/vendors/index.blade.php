@extends('layouts.app')

@section('title', 'Vendors - Software License Tracker')

@section('content')
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-user-tie"></i> Vendors
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Manage software vendors and suppliers</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('vendors.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-user-plus"></i> Add Vendor
            </a>
        </div>
    </div>

    <!-- Search Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('vendors.index') }}" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Search Vendor</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email or phone..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Vendors Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list-ul"></i> All Vendors
                <span class="badge bg-primary ms-2">{{ $vendors->total() }} Total</span>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Vendor Name</th>
                            <th style="width: 20%;">Email</th>
                            <th style="width: 15%;">Phone Number</th>
                            <th style="width: 10%;">Softwares</th>
                            <th style="width: 15%;">Address</th>
                            <th style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                            <tr>
                                <td>
                                    <div>
                                        <strong>
                                            <i class="fas fa-building"></i> {{ $vendor->name }}
                                        </strong>
                                    </div>
                                </td>
                                <td>
                                    @if($vendor->email)
                                        <a href="mailto:{{ $vendor->email }}" class="text-decoration-none">
                                            <i class="fas fa-envelope"></i> {{ $vendor->email }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($vendor->phone_number)
                                        <a href="tel:{{ $vendor->phone_number }}" class="text-decoration-none">
                                            <i class="fas fa-phone"></i> {{ $vendor->phone_number }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $vendor->software_inventories_count }}
                                    </span>
                                </td>
                                <td>
                                    @if($vendor->address)
                                        <small class="text-muted">{{ Str::limit($vendor->address, 20) }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('vendors.edit', $vendor->id) }}" 
                                           class="btn btn-outline-primary" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('vendors.destroy', $vendor->id) }}" 
                                              method="POST" 
                                              style="display:inline;"
                                              onsubmit="return confirm('Are you sure? This vendor has {{ $vendor->software_inventories_count }} software(s) assigned.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-outline-danger" 
                                                    title="Delete"
                                                    {{ $vendor->software_inventories_count > 0 ? 'disabled' : '' }}>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div style="color: #9ca3af;">
                                        <i class="fas fa-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-3">No vendors found</p>
                                        <a href="{{ route('vendors.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-user-plus"></i> Add First Vendor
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
            {{ $vendors->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection