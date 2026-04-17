@extends('layouts.app')

@section('title', 'Add Software - Software License Tracker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-plus-circle"></i> Add New Software License
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Register a new software or license</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-list-check"></i> License Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('inventory.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Location & Vendor Selection with Add New -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="location_id" class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt"></i> Location *
                                </label>
                                <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror" required onchange="toggleLocationForm()">
                                    <option value="">-- Select Location --</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }} ({{ $location->country }})
                                        </option>
                                    @endforeach
                                    <option value="new">+ Add New Location</option>
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="vendor_id" class="form-label fw-bold">
                                    <i class="fas fa-user-tie"></i> Vendor *
                                </label>
                                <select name="vendor_id" id="vendor_id" class="form-select @error('vendor_id') is-invalid @enderror" required onchange="toggleVendorForm()">
                                    <option value="">-- Select Vendor --</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                            {{ $vendor->name }}
                                        </option>
                                    @endforeach
                                    <option value="new">+ Add New Vendor</option>
                                </select>
                                @error('vendor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Hidden Location Form -->
                        <div id="location-form" style="display: none;" class="mb-4 p-3 border rounded bg-light">
                            <h6 class="mb-3"><i class="fas fa-plus"></i> Add New Location</h6>
                            <div class="mb-3">
                                <label for="location_name" class="form-label">Location Name *</label>
                                <input type="text" name="location_name" id="location_name" class="form-control" placeholder="e.g., Lagos, Abuja">
                            </div>
                            <div class="mb-3">
                                <label for="location_country" class="form-label">Country *</label>
                                <input type="text" name="location_country" id="location_country" class="form-control" placeholder="e.g., Nigeria">
                            </div>
                        </div>

                        <!-- Hidden Vendor Form -->
                        <div id="vendor-form" style="display: none;" class="mb-4 p-3 border rounded bg-light">
                            <h6 class="mb-3"><i class="fas fa-plus"></i> Add New Vendor</h6>
                            <div class="mb-3">
                                <label for="vendor_name" class="form-label">Vendor Name *</label>
                                <input type="text" name="vendor_name" id="vendor_name" class="form-control" placeholder="e.g., Microsoft Inc">
                            </div>
                            <div class="mb-3">
                                <label for="vendor_email" class="form-label">Email *</label>
                                <input type="email" name="vendor_email" id="vendor_email" class="form-control" placeholder="vendor@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="vendor_phone" class="form-label">Phone Number *</label>
                                <input type="text" name="vendor_phone" id="vendor_phone" class="form-control" placeholder="+234 803 305 7788">
                            </div>
                            <div class="mb-3">
                                <label for="vendor_address" class="form-label">Address *</label>
                                <input type="text" name="vendor_address" id="vendor_address" class="form-control" placeholder="Vendor address...">
                            </div>
                        </div>

                        <!-- Software Selection with Add New -->
                        <div class="mb-4">
                            <label for="software_id" class="form-label fw-bold">
                                <i class="fas fa-cube"></i> Software Name *
                            </label>
                            <select name="software_id" id="software_id" class="form-select @error('software_id') is-invalid @enderror" required onchange="toggleSoftwareForm()">
                                <option value="">-- Select Software --</option>
                                @foreach($software as $softwares)
                                    <option value="{{ $softwares->id }}" {{ old('software_id') == $softwares->id ? 'selected' : '' }}>
                                        {{ $softwares->name }} ({{ $softwares->oem }})
                                    </option>
                                @endforeach
                                <option value="new">+ Add New Software</option>
                            </select>
                            @error('software_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Hidden Software Form (appears when "Add New" selected) -->
                        <div id="software-form" style="display: none;" class="mb-4 p-3 border rounded bg-light">
                            <h6 class="mb-3"><i class="fas fa-plus"></i> Add New Software</h6>
                            <div class="mb-3">
                                <label for="software_name" class="form-label">Software Name *</label>
                                <input type="text" name="software_name" id="software_name" class="form-control" placeholder="e.g., Microsoft Office">
                            </div>
                            <div class="mb-3">
                                <label for="software_oem" class="form-label">OEM/Vendor *</label>
                                <input type="text" name="software_oem" id="software_oem" class="form-control" placeholder="e.g., Microsoft">
                            </div>
                            <div class="mb-3">
                                <label for="software_description" class="form-label">Description</label>
                                <input type="text" name="software_description" id="software_description" class="form-control" placeholder="Software description...">
                            </div>
                        </div>

                        <!-- Quantity & Currency -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="quantity" class="form-label fw-bold">
                                    <i class="fas fa-hashtag"></i> Quantity *
                                </label>
                                <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                       min="1" value="{{ old('quantity', 1) }}" required oninput="calculateTotal()">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="currency" class="form-label fw-bold" id="currency_label">
                                    <i class="fas fa-dollar-sign"></i> Currency (USD $) *
                                </label>
                                <select name="currency" id="currency" class="form-select @error('currency') is-invalid @enderror" required onchange="updateCurrencyLabel()">
                                    <option value="NGN" data-symbol="₦" {{ old('currency') == 'NGN' ? 'selected' : '' }}>NGN ₦ (Nigerian Naira)</option>
                                    <option value="USD" data-symbol="$" {{ old('currency', 'USD') == 'USD' ? 'selected' : '' }}>USD $ (US Dollar)</option>
                                    <option value="INR" data-symbol="₹" {{ old('currency') == 'INR' ? 'selected' : '' }}>INR ₹ (Indian Rupee)</option>
                                    <option value="EUR" data-symbol="€" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR € (Euro)</option>
                                    <option value="GBP" data-symbol="£" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP £ (British Pound)</option>
                                </select>
                                @error('currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Cost Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="unit_cost" class="form-label fw-bold" id="unit_cost_label">
                                    <i class="fas fa-tag"></i> Unit Cost (USD $)
                                </label>
                                <input type="number" name="unit_cost" id="unit_cost" class="form-control @error('unit_cost') is-invalid @enderror" 
                                       step="0.01" value="{{ old('unit_cost', 0) }}" placeholder="0.00" oninput="calculateTotal()">
                                <small class="form-text text-muted">Price per unit/license</small>
                                @error('unit_cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="total_cost" class="form-label fw-bold" id="total_cost_label">
                                    <i class="fas fa-money-bill-wave"></i> Total Cost with VAT (USD $)
                                </label>
                                <input type="number" name="total_cost" id="total_cost" class="form-control @error('total_cost') is-invalid @enderror" 
                                       step="0.01" value="{{ old('total_cost', 0) }}" placeholder="0.00" readonly>
                                <small class="form-text text-muted">Total cost (quantity × unit cost) + 7.5% VAT</small>
                                @error('total_cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Purchase Date -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="purchase_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-alt"></i> Purchase Date
                                </label>
                                <input type="date" name="purchase_date" id="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                       value="{{ old('purchase_date') }}">
                                @error('purchase_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- License Date Type Selection -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-clock"></i> License Duration Type *
                                </label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="license_date_type" id="activation_type" 
                                           value="activation" {{ old('license_date_type', 'activation') == 'activation' ? 'checked' : '' }} onchange="toggleDateFields()">
                                    <label class="form-check-label" for="activation_type">
                                        <i class="fas fa-play-circle"></i> Activation Date (Auto-expire in 1 year)
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="license_date_type" id="expiry_type" 
                                           value="expiry" {{ old('license_date_type') == 'expiry' ? 'checked' : '' }} onchange="toggleDateFields()">
                                    <label class="form-check-label" for="expiry_type">
                                        <i class="fas fa-stop-circle"></i> Expiry Date (Manual)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Activation/Expiry Dates Container -->
                        <div class="row mb-4">
                            <!-- Activation Date Field (shown by default) -->
                            <div class="col-md-6" id="activation_date_container">
                                <label for="activation_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-check"></i> Activation Date *
                                </label>
                                <input type="date" name="activation_date" id="activation_date" 
                                       class="form-control @error('renewal_date') is-invalid @enderror" 
                                       value="{{ old('activation_date', old('renewal_date')) }}" required onchange="calculateAutoExpiryDate()">
                                <small class="form-text text-muted">Software will expire 1 year from this date</small>
                                @error('renewal_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Auto-calculated Expiry Date (shown by default - read only) -->
                            <div class="col-md-6" id="auto_expiry_container">
                                <label for="auto_expiry_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-times"></i> Auto Expiry Date (Read-only)
                                </label>
                                <input type="date" id="auto_expiry_date" 
                                       class="form-control" readonly>
                                <small class="form-text text-muted">Automatically set to 1 year after activation</small>
                            </div>

                            <!-- Manual Expiry Date Field (hidden by default) -->
                            <div class="col-md-6" id="manual_expiry_container" style="display: none;">
                                <label for="manual_expiry_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-times"></i> Expiry Date *
                                </label>
                                <input type="date" name="manual_expiry_date" id="manual_expiry_date" 
                                       class="form-control @error('renewal_date') is-invalid @enderror" 
                                       value="{{ old('manual_expiry_date', old('renewal_date')) }}" onchange="updateRenewalDate()">
                                <small class="form-text text-muted">When the license expires</small>
                                @error('renewal_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Hidden renewal_date field - populated based on activation/expiry selection -->
                        <input type="hidden" name="renewal_date" id="renewal_date">

                        <!-- License Key & Remarks -->
                        <div class="mb-4">
                            <label for="license_key" class="form-label fw-bold">
                                <i class="fas fa-key"></i> License Key
                            </label>
                            <input type="text" name="license_key" id="license_key" class="form-control @error('license_key') is-invalid @enderror" 
                                   value="{{ old('license_key') }}" placeholder="e.g., XXXX-XXXX-XXXX-XXXX">
                            @error('license_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="remark" class="form-label fw-bold">
                                <i class="fas fa-sticky-note"></i> Remarks
                            </label>
                            <textarea name="remark" id="remark" class="form-control @error('remark') is-invalid @enderror" 
                                      rows="3" placeholder="Add any notes about this license...">{{ old('remark') }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Add Software License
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
        // VAT Rate constant
        const VAT_RATE = 0.075; // 7.5%

        // Currency symbols mapping
        const currencySymbols = {
            'NGN': '₦',
            'USD': '$',
            'INR': '₹',
            'EUR': '€',
            'GBP': '£'
        };

        // Toggle Software Form
        function toggleSoftwareForm() {
            const select = document.getElementById('software_id');
            const form = document.getElementById('software-form');
            const inputs = form.querySelectorAll('input');
            
            if (select.value === 'new') {
                form.style.display = 'block';
                inputs.forEach(input => input.required = true);
            } else {
                form.style.display = 'none';
                inputs.forEach(input => input.required = false);
            }
        }

        // Toggle Location Form
        function toggleLocationForm() {
            const select = document.getElementById('location_id');
            const form = document.getElementById('location-form');
            const inputs = form.querySelectorAll('input[name="location_name"], input[name="location_country"]');
            
            if (select.value === 'new') {
                form.style.display = 'block';
                inputs.forEach(input => input.required = true);
            } else {
                form.style.display = 'none';
                inputs.forEach(input => input.required = false);
            }
        }

        // Toggle Vendor Form
        function toggleVendorForm() {
            const select = document.getElementById('vendor_id');
            const form = document.getElementById('vendor-form');
            const inputs = form.querySelectorAll('input');
            
            if (select.value === 'new') {
                form.style.display = 'block';
                inputs.forEach(input => input.required = true);
            } else {
                form.style.display = 'none';
                inputs.forEach(input => input.required = false);
            }
        }

        // Update currency label with symbol
        function updateCurrencyLabel() {
            const currencySelect = document.getElementById('currency');
            const currencyCode = currencySelect.value;
            const currencySymbol = currencySymbols[currencyCode] || currencyCode;

            // Update all currency labels
            document.getElementById('currency_label').innerHTML = `
                <i class="fas fa-dollar-sign"></i> Currency (${currencyCode} ${currencySymbol}) *
            `;
            
            document.getElementById('unit_cost_label').innerHTML = `
                <i class="fas fa-tag"></i> Unit Cost (${currencyCode} ${currencySymbol})
            `;
            
            document.getElementById('total_cost_label').innerHTML = `
                <i class="fas fa-money-bill-wave"></i> Total Cost with VAT (${currencyCode} ${currencySymbol})
            `;

            // Recalculate total cost
            calculateTotal();
        }

        // Toggle between activation and expiry date fields
        function toggleDateFields() {
            const activationType = document.getElementById('activation_type').checked;
            const activationContainer = document.getElementById('activation_date_container');
            const autoExpiryContainer = document.getElementById('auto_expiry_container');
            const manualExpiryContainer = document.getElementById('manual_expiry_container');
            const activationDateInput = document.getElementById('activation_date');
            const manualExpiryInput = document.getElementById('manual_expiry_date');

            if (activationType) {
                // Show activation date and auto expiry
                activationContainer.style.display = 'block';
                autoExpiryContainer.style.display = 'block';
                manualExpiryContainer.style.display = 'none';
                activationDateInput.required = true;
                manualExpiryInput.required = false;
            } else {
                // Show manual expiry date only
                activationContainer.style.display = 'none';
                autoExpiryContainer.style.display = 'none';
                manualExpiryContainer.style.display = 'block';
                activationDateInput.required = false;
                manualExpiryInput.required = true;
            }

            // Update the hidden renewal_date field
            updateRenewalDate();
        }

        // Calculate auto expiry date (1 year from activation)
        function calculateAutoExpiryDate() {
            const activationDateInput = document.getElementById('activation_date');
            const autoExpiryInput = document.getElementById('auto_expiry_date');

            if (activationDateInput.value) {
                const activationDate = new Date(activationDateInput.value);
                const expiryDate = new Date(activationDate);
                expiryDate.setFullYear(expiryDate.getFullYear() + 1); // Add 1 year

                const year = expiryDate.getFullYear();
                const month = String(expiryDate.getMonth() + 1).padStart(2, '0');
                const day = String(expiryDate.getDate()).padStart(2, '0');

                autoExpiryInput.value = `${year}-${month}-${day}`;
            } else {
                autoExpiryInput.value = '';
            }

            // Update hidden renewal_date field
            updateRenewalDate();
        }

        // Update the hidden renewal_date field based on selected type
        function updateRenewalDate() {
            const renewalDateInput = document.getElementById('renewal_date');
            const activationType = document.getElementById('activation_type').checked;

            if (activationType) {
                // Use auto expiry date
                renewalDateInput.value = document.getElementById('auto_expiry_date').value;
            } else {
                // Use manual expiry date
                renewalDateInput.value = document.getElementById('manual_expiry_date').value;
            }
        }

        // Auto-calculate total cost with VAT when unit cost or quantity changes
        function calculateTotal() {
            const unitCost = parseFloat(document.getElementById('unit_cost').value) || 0;
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            const subtotal = unitCost * quantity;
            const vat = subtotal * VAT_RATE;
            const totalCost = subtotal + vat;

            document.getElementById('total_cost').value = totalCost.toFixed(2);
        }

        // Form submission handler
        document.querySelector('form').addEventListener('submit', function(e) {
            updateRenewalDate();
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCurrencyLabel();
            toggleDateFields();
            calculateAutoExpiryDate();
            calculateTotal();
        });
    </script>
@endsection