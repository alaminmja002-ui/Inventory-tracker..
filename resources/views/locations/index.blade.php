@extends('layouts.app')

@section('title', 'Locations - Software License Tracker')

@section('content')
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-map-marker-alt"></i> Locations
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Manage office locations and installations</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('locations.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-map-pin"></i> Add Location
            </a>
        </div>
    </div>

    <!-- Search Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('locations.index') }}" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Search Location</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by name or country..." value="{{ request('search') }}">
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

    <!-- Locations Grid -->
    <div class="row mb-4">
        @forelse($locations as $location)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">
                                    <i class="fas fa-map-marker-alt" style="color: #4f46e5;"></i> {{ $location->name }}
                                </h5>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-globe"></i> {{ $location->country }}
                                </p>
                            </div>
                            <span class="badge bg-primary">{{ $location->software_inventories_count }}</span>
                        </div>

                        @if($location->address)
                            <p class="card-text text-muted mb-3">
                                <small>
                                    <i class="fas fa-building"></i> {{ $location->address }}
                                </small>
                            </p>
                        @endif

                        <div class="progress mb-3" style="height: 6px;">
                            <div class="progress-bar" style="width: {{ ($location->software_inventories_count / $locations->sum('software_inventories_count') * 100) ?? 0 }}%"></div>
                        </div>

                        <p class="card-text">
                            <small class="text-muted">
                                <strong>Software:</strong> {{ $location->software_inventories_count }}
                            </small>
                        </p>

                        <div class="btn-group btn-group-sm w-100" role="group">
                            <a href="{{ route('locations.edit', $location->id) }}" 
                               class="btn btn-outline-primary" 
                               title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('locations.destroy', $location->id) }}" 
                                  method="POST" 
                                  style="display:inline; flex: 1;"
                                  onsubmit="return confirm('Are you sure? This location has {{ $location->software_inventories_count }} software(s) assigned.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-outline-danger w-100" 
                                        title="Delete"
                                        {{ $location->software_inventories_count > 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body py-5 text-center">
                        <div style="color: #9ca3af;">
                            <i class="fas fa-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-3">No locations found</p>
                            <a href="{{ route('locations.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-map-pin"></i> Add First Location
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Statistics Section -->
    @if($locations->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Location Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Location</th>
                                        <th>Country</th>
                                        <th>Software Count</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $totalSoftware = $locations->sum('software_inventories_count');
                                    @endphp
                                    @foreach($locations as $location)
                                        <tr>
                                            <td>
                                                <strong>{{ $location->name }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $location->country }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ $location->software_inventories_count }}</span>
                                            </td>
                                            <td>
                                                @if($totalSoftware > 0)
                                                    @php
                                                        $percentage = ($location->software_inventories_count / $totalSoftware * 100);
                                                    @endphp
                                                    <div class="progress" style="height: 20px;">
                                                        <div class="progress-bar" 
                                                             style="width: {{ $percentage }}%; background-color: #4f46e5;">
                                                            {{ number_format($percentage, 1) }}%
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Pagination -->
    @if($locations->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                {{ $locations->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
@endsection