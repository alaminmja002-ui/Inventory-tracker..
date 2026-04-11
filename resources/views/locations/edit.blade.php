@extends('layouts.app')

@section('title', 'Edit Location - Software License Tracker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-edit"></i> Edit Location
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Update location information</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt"></i> {{ $location->name }}
                        <span class="badge bg-light text-dark ms-2">
                            {{ $location->software_inventories_count }} Software(s)
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('locations.update', $location->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Location Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt"></i> Location Name *
                            </label>
                            <input type="text" name="name" id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ $location->name }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country -->
                        <div class="mb-4">
                            <label for="country" class="form-label fw-bold">
                                <i class="fas fa-globe"></i> Country *
                            </label>
                            <select name="country" id="country" 
                                    class="form-select @error('country') is-invalid @enderror" 
                                    required>
                                <option value="">-- Select Country --</option>
                                <option value="Nigeria" {{ $location->country == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                                <option value="India" {{ $location->country == 'India' ? 'selected' : '' }}>India</option>
                                <option value="United States" {{ $location->country == 'United States' ? 'selected' : '' }}>United States</option>
                                <option value="United Kingdom" {{ $location->country == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                <option value="Canada" {{ $location->country == 'Canada' ? 'selected' : '' }}>Canada</option>
                                <option value="Australia" {{ $location->country == 'Australia' ? 'selected' : '' }}>Australia</option>
                                <option value="South Africa" {{ $location->country == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                                <option value="Ghana" {{ $location->country == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                                <option value="Kenya" {{ $location->country == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                                <option value="Singapore" {{ $location->country == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                <option value="Other" {{ $location->country == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">
                                <i class="fas fa-home"></i> Address
                            </label>
                            <textarea name="address" id="address" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      rows="4">{{ $location->address }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle"></i>
                            <strong>Associated Software:</strong> 
                            This location is currently used by {{ $location->software_inventories_count }} software license(s).
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update Location
                            </button>
                            <a href="{{ route('locations.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Software Using This Location -->
            @if($location->software_inventories_count > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-boxes"></i> Software at This Location
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Software</th>
                                        <th>Vendor</th>
                                        <th>Quantity</th>
                                        <th>Renewal Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($location->softwareInventories as $inv)
                                        <tr>
                                            <td>
                                                <strong>{{ $inv->software->name }}</strong>
                                            </td>
                                            <td>{{ $inv->vendor->name }}</td>
                                            <td>{{ $inv->quantity }}</td>
                                            <td>{{ $inv->renewal_date->format('M d, Y') }}</td>
                                            <td>
                                                @php
                                                    $isExpired = $inv->isExpired();
                                                    $daysRemaining = $inv->getDaysRemainingAttribute();
                                                @endphp
                                                @if($isExpired)
                                                    <span class="badge status-expired">Expired</span>
                                                @elseif($daysRemaining <= 30)
                                                    <span class="badge status-expiring">Expiring Soon</span>
                                                @else
                                                    <span class="badge status-active">Active</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection