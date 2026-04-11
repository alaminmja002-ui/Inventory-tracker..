@extends('layouts.app')

@section('title', 'Edit Software - Software License Tracker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-edit"></i> Edit Software License
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Update license information</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-cube"></i> {{ $inventory->software->name }} 
                        <span class="badge bg-light text-dark ms-2">{{ $inventory->location->name }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('inventory.update', $inventory->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Software Selection -->
                        <div class="mb-4">
                            <label for="software_id" class="form-label fw-bold">
                                <i class="fas fa-cube"></i> Software Name *
                            </label>
                            <select name="software_id" id="software_id" class="form-select @error('software_id') is-invalid @enderror" required>
                                <option value="">-- Select Software --</option>
                                @foreach($softwares as $software)
                                    <option value="{{ $software->id }}" {{ $inventory->software_id == $software->id ? 'selected' : '' }}>
                                        {{ $software->name }} ({{ $software->oem }})
                                    </option>
                                @endforeach
                            </select>
                            @error('software_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Location Selection -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="location_id" class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt"></i> Location *
                                </label>
                                <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
                                    <option value="">-- Select Location --</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ $inventory->location_id == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }} ({{ $location->country }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="vendor_id" class="form-label fw-bold">
                                    <i class="fas fa-user-tie"></i> Vendor *
                                </label>
                                <select name="vendor_id" id="vendor_id" class="form-select @error('vendor_id') is-invalid @enderror" required>
                                    <option value="">-- Select Vendor --</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ $inventory->vendor_id == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vendor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Quantity & Currency -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="quantity" class="form-label fw-bold">
                                    <i class="fas fa-hashtag"></i> Quantity *
                                </label>
                                <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                       min="1" value="{{ $inventory->quantity }}" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="currency" class="form-label fw-bold">
                                    <i class="fas fa-dollar-sign"></i> Currency *
                                </label>
                                <select name="currency" id="currency" class="form-select @error('currency') is-invalid @enderror" required>
                                    <option value="NGN" {{ $inventory->currency == 'NGN' ? 'selected' : '' }}>NGN (Nigerian Naira)</option>
                                    <option value="USD" {{ $inventory->currency == 'USD' ? 'selected' : '' }}>USD (US Dollar)</option>
                                    <option value="INR" {{ $inventory->currency == 'INR' ? 'selected' : '' }}>INR (Indian Rupee)</option>
                                    <option value="EUR" {{ $inventory->currency == 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                    <option value="GBP" {{ $inventory->currency == 'GBP' ? 'selected' : '' }}>GBP (British Pound)</option>
                                </select>
                                @error('currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Cost Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="unit_cost" class="form-label fw-bold">
                                    <i class="fas fa-tag"></i> Unit Cost
                                </label>
                                <input type="number" name="unit_cost" id="unit_cost" class="form-control @error('unit_cost') is-invalid @enderror" 
                                       step="0.01" value="{{ $inventory->unit_cost }}">
                                @error('unit_cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="total_cost" class="form-label fw-bold">
                                    <i class="fas fa-money-bill-wave"></i> Total Cost
                                </label>
                                <input type="number" name="total_cost" id="total_cost" class="form-control @error('total_cost') is-invalid @enderror" 
                                       step="0.01" value="{{ $inventory->total_cost }}">
                                @error('total_cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Dates -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="purchase_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-alt"></i> Purchase Date
                                </label>
                                <input type="date" name="purchase_date" id="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                       value="{{ $inventory->purchase_date ? $inventory->purchase_date->format('Y-m-d') : '' }}">
                                @error('purchase_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="renewal_date" class="form-label fw-bold">
                                    <i class="fas fa-sync"></i> Renewal/Expiry Date *
                                </label>
                                <input type="date" name="renewal_date" id="renewal_date" class="form-control @error('renewal_date') is-invalid @enderror" 
                                       value="{{ $inventory->renewal_date->format('Y-m-d') }}" required>
                                @error('renewal_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- License Key & Remarks -->
                        <div class="mb-4">
                            <label for="license_key" class="form-label fw-bold">
                                <i class="fas fa-key"></i> License Key
                            </label>
                            <input type="text" name="license_key" id="license_key" class="form-control @error('license_key') is-invalid @enderror" 
                                   value="{{ $inventory->license_key }}">
                            @error('license_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="remark" class="form-label fw-bold">
                                <i class="fas fa-sticky-note"></i> Remarks
                            </label>
                            <textarea name="remark" id="remark" class="form-control @error('remark') is-invalid @enderror" 
                                      rows="3">{{ $inventory->remark }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-flag"></i> Status *
                            </label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ $inventory->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="expiring_soon" {{ $inventory->status == 'expiring_soon' ? 'selected' : '' }}>Expiring Soon</option>
                                <option value="expired" {{ $inventory->status == 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="archived" {{ $inventory->status == 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="alert alert-info mb-4">
                            <i class="fas fa-info-circle"></i>
                            <strong>Current Status:</strong> 
                            @php
                                $daysRemaining = $inventory->getDaysRemainingAttribute();
                                $isExpired = $inventory->isExpired();
                            @endphp
                            @if($isExpired)
                                This license has expired ({{ abs($daysRemaining) }} days ago)
                            @else
                                {{ $daysRemaining }} days until renewal/expiry
                            @endif
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update License
                            </button>
                            <a href="{{ route('inventory.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-calculate total cost when unit cost or quantity changes
        document.getElementById('unit_cost').addEventListener('input', calculateTotal);
        document.getElementById('quantity').addEventListener('input', calculateTotal);

        function calculateTotal() {
            const unitCost = parseFloat(document.getElementById('unit_cost').value) || 0;
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            const totalCost = unitCost * quantity;
            document.getElementById('total_cost').value = totalCost.toFixed(2);
        }
    </script>
@endsection