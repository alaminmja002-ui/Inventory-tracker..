@extends('layouts.app')

@section('title', 'Software Inventory - Software License Tracker')

@section('content')
    <!-- Page Header -->
  <!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h1 style="color: white; font-weight: 700;">
            <i class="fas fa-boxes"></i> Software Inventory
        </h1>
        <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Manage all software licenses and installations</p>
    </div>
    <div class="col-md-4 text-end">
        @auth
            @if(auth()->user()->role === 'admin' || auth()->user()->is_admin === 1)
                <button class="btn btn-success btn-lg me-2" data-bs-toggle="modal" data-bs-target="#importExcelModal">
                    <i class="fas fa-file-import"></i> Import Excel
                </button>
                <a href="{{ route('inventory.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus-circle"></i> Add Software
                </a>
            @endif
        @endauth
    </div>
</div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('import_summary'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <strong><i class="fas fa-info-circle"></i> Import Summary</strong>
            <ul class="mb-0 mt-2">
                <li><i class="fas fa-check-circle" style="color: #10b981;"></i> Successfully imported: <strong>{{ session('import_summary')['success'] }}</strong> records</li>
                @if(session('import_summary')['failed'] > 0)
                    <li><i class="fas fa-times-circle" style="color: #ef4444;"></i> Failed: <strong>{{ session('import_summary')['failed'] }}</strong> records</li>
                @endif
                @if(session('import_summary')['skipped'] > 0)
                    <li><i class="fas fa-forward" style="color: #f59e0b;"></i> Skipped: <strong>{{ session('import_summary')['skipped'] }}</strong> records</li>
                @endif
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Import Excel Modal -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" aria-labelledby="importExcelLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="importExcelLabel">
                        <i class="fas fa-file-import"></i> Import Software Licenses from Excel
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="excelImportForm" enctype="multipart/form-data" method="POST" action="{{ route('inventory.import') }}">
                        @csrf

                        <!-- Instructions -->
                        <div class="alert alert-info border-0">
                            <strong><i class="fas fa-lightbulb"></i> Import Instructions:</strong>
                            <ul class="mb-0 mt-2">
                                <li><strong>Step 1:</strong> Download the Excel template using the button below</li>
                                <li><strong>Step 2:</strong> Fill in your software license data following the template format</li>
                                <li><strong>Step 3:</strong> Select the file and click "Import Records"</li>
                                <li style="color: #ef4444;"><strong>Date Format:</strong> Must be DD/MM/YYYY (example: 20/12/2025)</li>
                                <li style="color: #ef4444;"><strong>Currency:</strong> NGN, USD, INR, EUR, or GBP</li>
                            </ul>
                        </div>

                        <!-- Required Fields Info -->
                        <div class="alert alert-warning border-0">
                            <strong><i class="fas fa-asterisk"></i> Required Columns in Excel:</strong>
                            <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                                <li>Software Name</li>
                                <li>OEM</li>
                                <li>Vendor Name</li>
                                <li>Vendor Email</li>
                                <li>Vendor Phone</li>
                                <li>Vendor Address</li>
                                <li>Location Name</li>
                                <li>Quantity</li>
                                <li>Unit Cost</li>
                                <li>Currency</li>
                                <li>Renewal Date (DD/MM/YYYY)</li>
                                <li>Purchase Date (DD/MM/YYYY)</li>
                                <li>License Key (Optional)</li>
                                <li>Remarks (Optional)</li>
                            </ul>
                        </div>

                        <!-- Download Template Button -->
                        <div class="mb-4">
                            <a href="{{ route('inventory.downloadTemplate') }}" class="btn btn-outline-primary btn-sm" target="_blank">
                                <i class="fas fa-download"></i> Download Excel Template
                            </a>
                            <small class="d-block mt-2 text-muted">
                                <i class="fas fa-info-circle"></i> Download and fill the template to ensure correct format
                            </small>
                        </div>

                        <hr>

                        <!-- File Upload Input -->
                        <div class="mb-4">
                            <label for="excel_file" class="form-label fw-bold">
                                <i class="fas fa-file-excel" style="color: #10b981;"></i> Select Excel File *
                            </label>
                            <input type="file" class="form-control @error('excel_file') is-invalid @enderror" 
                                   id="excel_file" name="excel_file" accept=".xlsx,.xls,.csv" required 
                                   onchange="validateFile(this)">
                            <small class="form-text text-muted d-block mt-2">
                                <i class="fas fa-file-alt"></i> Accepted formats: Excel (.xlsx, .xls) or CSV (.csv)
                            </small>
                            <div id="fileError" class="invalid-feedback d-none"></div>
                            @error('excel_file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Info Display -->
                        <div id="fileInfo" class="mb-4 p-3 bg-light rounded d-none">
                            <small>
                                <strong>Selected File:</strong> <span id="fileName"></span><br>
                                <strong>File Size:</strong> <span id="fileSize"></span><br>
                                <strong>Type:</strong> <span id="fileType"></span>
                            </small>
                        </div>

                        <!-- Duplicate Handling Option -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-copy"></i> If Duplicate Licenses Found:
                            </label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_action" id="duplicate_skip" 
                                       value="skip" checked required>
                                <label class="form-check-label" for="duplicate_skip">
                                    <strong>Skip duplicates</strong> - Don't overwrite existing records (recommended)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="duplicate_action" id="duplicate_update" 
                                       value="update" required>
                                <label class="form-check-label" for="duplicate_update">
                                    <strong>Update duplicates</strong> - Replace existing records with new data
                                </label>
                            </div>
                        </div>

                        <!-- Progress Bar (Hidden by default) -->
                        <div id="importProgress" style="display: none;" class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-hourglass-start"></i> Upload Progress
                            </label>
                            <div class="progress mb-2" style="height: 25px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" id="progressBar" 
                                     role="progressbar" style="width: 0%; font-size: 0.8rem;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    <span id="progressText">0%</span>
                                </div>
                            </div>
                            <small id="statusText" class="text-muted">Preparing upload...</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" form="excelImportForm" class="btn btn-primary" id="importBtn">
                        <i class="fas fa-upload"></i> Import Records
                    </button>
                </div>
            </div>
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
                                        @auth
                                            @if(auth()->user()->is_admin)
                                                <a href="{{ route('inventory.create') }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-plus"></i> Add First Software
                                                </a>
                                            @endif
                                        @endauth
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

    <script>
        // File Validation Function
        function validateFile(input) {
            const fileError = document.getElementById('fileError');
            const fileInfo = document.getElementById('fileInfo');
            
            if (!input.files || input.files.length === 0) {
                fileInfo.classList.add('d-none');
                fileError.classList.add('d-none');
                return;
            }

            const file = input.files[0];
            const allowedExtensions = ['xlsx', 'xls', 'csv'];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            const maxFileSize = 10 * 1024 * 1024; // 10MB

            fileError.classList.add('d-none');

            // Validate file type
            if (!allowedExtensions.includes(fileExtension)) {
                fileError.textContent = '❌ Invalid file type. Please select a valid Excel file (.xlsx, .xls, or .csv)';
                fileError.classList.remove('d-none');
                input.value = '';
                fileInfo.classList.add('d-none');
                return;
            }

            // Validate file size
            if (file.size > maxFileSize) {
                fileError.textContent = '❌ File is too large. Maximum file size is 10MB.';
                fileError.classList.remove('d-none');
                input.value = '';
                fileInfo.classList.add('d-none');
                return;
            }

            // Display file info
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = (file.size / 1024).toFixed(2) + ' KB';
            document.getElementById('fileType').textContent = fileExtension.toUpperCase();
            fileInfo.classList.remove('d-none');
        }

        // Handle Excel Import Form Submission
        document.getElementById('excelImportForm').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('excel_file');
            const file = fileInput.files[0];

            // Validate file selection
            if (!file) {
                e.preventDefault();
                alert('Please select an Excel file to import.');
                return false;
            }

            // Show progress bar
            document.getElementById('importProgress').style.display = 'block';
            document.getElementById('importBtn').disabled = true;

            // Simulate progress
            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 25;
                if (progress > 90) progress = 90;
                updateProgress(progress);
            }, 500);

            // Clear interval after upload
            setTimeout(() => clearInterval(interval), 5000);
        });

        // Update progress bar
        function updateProgress(percent) {
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const statusText = document.getElementById('statusText');

            progressBar.style.width = percent + '%';
            progressBar.setAttribute('aria-valuenow', percent);
            progressText.textContent = Math.round(percent) + '%';

            if (percent < 30) {
                statusText.textContent = 'Reading file...';
            } else if (percent < 60) {
                statusText.textContent = 'Processing records...';
            } else if (percent < 90) {
                statusText.textContent = 'Validating data...';
            } else {
                statusText.textContent = 'Finalizing import...';
            }
        }

        // Auto-hide alerts after 8 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            if (alert.classList.contains('alert-success') || alert.classList.contains('alert-info')) {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 8000);
            }
        });
    </script>
@endsection