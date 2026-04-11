@extends('layouts.app')

@section('title', 'Add Vendor - Software License Tracker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-user-plus"></i> Add New Vendor
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Register a new software vendor or supplier</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-tie"></i> Vendor Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vendors.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Vendor Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-building"></i> Vendor Name *
                            </label>
                            <input type="text" name="name" id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="e.g., DCK Ltd, Microsoft, Adobe" 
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
                                   value="{{ old('email') }}" 
                                   placeholder="vendor@example.com">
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
                                   value="{{ old('phone_number') }}" 
                                   placeholder="e.g., +234 803 305 7788">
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
                                      rows="3" 
                                      placeholder="Vendor's physical address...">{{ old('address') }}</textarea>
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
                                      rows="3" 
                                      placeholder="Additional notes about this vendor (payment terms, SLA, etc)...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle"></i>
                            <strong>Note:</strong> 
                            Only the vendor name is required. You can add other details later.
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Add Vendor
                            </button>
                            <a href="{{ route('vendors.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Helpful Tips -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Tips</h5>
                </div>
                <div class="card-body">
                    <ul>
                        <li>Include the vendor's official company name</li>
                        <li>Keep contact information up to date for easier communication</li>
                        <li>Add notes about special terms, discounts, or support SLAs</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection