@extends('layouts.app')

@section('title', 'Edit Vendor - Software License Tracker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-edit"></i> Edit Vendor
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Update vendor information</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user-tie"></i> {{ $vendor->name }}
                        <span class="badge bg-light text-dark ms-2">
                            {{ $vendor->software_inventories_count }} Software(s)
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vendors.update', $vendor->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Vendor Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-building"></i> Vendor Name *
                            </label>
                            <input type="text" name="name" id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ $vendor->name }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" name="email" id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ $vendor->email }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="mb-4">
                            <label for="phone_number" class="form-label fw-bold">
                                <i class="fas fa-phone"></i> Phone Number
                            </label>
                            <input type="text" name="phone_number" id="phone_number" 
                                   class="form-control @error('phone_number') is-invalid @enderror" 
                                   value="{{ $vendor->phone_number }}">
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </label>
                            <textarea name="address" id="address" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      rows="3">{{ $vendor->address }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label fw-bold">
                                <i class="fas fa-sticky-note"></i> Notes
                            </label>
                            <textarea name="notes" id="notes" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3">{{ $vendor->notes }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle"></i>
                            <strong>Associated Software:</strong> 
                            This vendor is currently used by {{ $vendor->software_inventories_count }} software license(s).
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update Vendor
                            </button>
                            <a href="{{ route('vendors.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Software Using This Vendor -->
            @if($vendor->software_inventories_count > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-boxes"></i> Software Using This Vendor
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Software</th>
                                        <th>Location</th>
                                        <th>Quantity</th>
                                        <th>Renewal Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($vendor->softwareInventories as $inv)
                                        <tr>
                                            <td>
                                                <strong>{{ $inv->software->name }}</strong>
                                            </td>
                                            <td>{{ $inv->location->name }}</td>
                                            <td>{{ $inv->quantity }}</td>
                                            <td>{{ $inv->renewal_date->format('M d, Y') }}</td>
                                            <td>
                                                @php
                                                    $isExpired = $inv->isExpired();
                                                @endphp
                                                @if($isExpired)
                                                    <span class="badge status-expired">Expired</span>
                                                @elseif($inv->is_expiring_soon)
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