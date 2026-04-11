@extends('layouts.app')

@section('title', 'Add Location - Software License Tracker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-map-pin"></i> Add New Location
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Register a new office or installation location</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-building"></i> Location Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('locations.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Location Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt"></i> Location Name *
                            </label>
                            <input type="text" name="name" id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="e.g., Lagos, Abuja, Delhi" 
                                   required>
                            <small class="form-text text-muted">Enter the city or office name</small>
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
                                <option value="Nigeria" {{ old('country') == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                                <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>India</option>
                                <option value="United States" {{ old('country') == 'United States' ? 'selected' : '' }}>United States</option>
                                <option value="United Kingdom" {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                <option value="Canada" {{ old('country') == 'Canada' ? 'selected' : '' }}>Canada</option>
                                <option value="Australia" {{ old('country') == 'Australia' ? 'selected' : '' }}>Australia</option>
                                <option value="South Africa" {{ old('country') == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                                <option value="Ghana" {{ old('country') == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                                <option value="Kenya" {{ old('country') == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                                <option value="Singapore" {{ old('country') == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                <option value="Other" {{ old('country') == 'Other' ? 'selected' : '' }}>Other</option>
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
                                      rows="4" 
                                      placeholder="Full address of the office/location...">{{ old('address') }}</textarea>
                            <small class="form-text text-muted">Include street, building, postal code, etc.</small>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle"></i>
                            <strong>Note:</strong> 
                            Only location name and country are required. You can add full address details later.
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Add Location
                            </button>
                            <a href="{{ route('locations.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Tips -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Quick Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Use clear, recognizable names for locations (e.g., "Lagos Office", "Delhi Tech Hub")</li>
                        <li>Include the country to avoid confusion with similarly named cities</li>
                        <li>You can add full address details in the edit form later</li>
                        <li>Each location can have multiple software licenses assigned to it</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection