@extends('layouts.app')

@section('title', 'Download Excel Template - Software License Tracker')

@section('content')
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 style="color: white; font-weight: 700;">
                <i class="fas fa-file-download"></i> Download Excel Template
            </h1>
            <p style="color: rgba(255,255,255,0.8); margin-top: 5px;">Download and fill the template to import software licenses</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-excel"></i> Excel Import Template
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Download Button -->
                    <div class="mb-4 text-center">
                        <a href="{{ route('inventory.downloadTemplate') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-download"></i> Download Template
                        </a>
                    </div>

                    <!-- Instructions -->
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> How to Use This Template</h5>
                        <ol>
                            <li><strong>Download the file</strong> using the button above</li>
                            <li><strong>Open in Excel</strong> or Google Sheets</li>
                            <li><strong>Fill in your data</strong> following the format shown below</li>
                            <li><strong>Save the file</strong> as .xlsx or .csv</li>
                            <li><strong>Import</strong> using the Import Excel button on the Inventory page</li>
                        </ol>
                    </div>

                    <!-- Required Fields Info -->
                    <div class="alert alert-warning">
                        <h5><i class="fas fa-asterisk"></i> Required Columns</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul>
                                    <li><strong>Software Name</strong> - Name of the software</li>
                                    <li><strong>OEM</strong> - Original Equipment Manufacturer</li>
                                    <li><strong>Vendor Name</strong> - Software vendor/supplier</li>
                                    <li><strong>Vendor Email</strong> - Vendor contact email</li>
                                    <li><strong>Vendor Phone</strong> - Vendor contact phone</li>
                                    <li><strong>Vendor Address</strong> - Vendor address</li>
                                    <li><strong>Location Name</strong> - Where software is installed</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li><strong>Quantity</strong> - Number of licenses</li>
                                    <li><strong>Unit Cost</strong> - Price per license</li>
                                    <li><strong>Currency</strong> - NGN, USD, INR, EUR, or GBP</li>
                                    <li><strong>Renewal Date</strong> - License expiry date (DD/MM/YYYY)</li>
                                    <li><strong>Purchase Date</strong> - When purchased (DD/MM/YYYY)</li>
                                    <li><strong>License Key</strong> - Software serial number (optional)</li>
                                    <li><strong>Remarks</strong> - Any notes (optional)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Template Preview Table -->
                    <div class="alert alert-secondary">
                        <h5><i class="fas fa-table"></i> Template Preview</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Software Name</th>
                                        <th>OEM</th>
                                        <th>Vendor Name</th>
                                        <th>Vendor Email</th>
                                        <th>Vendor Phone</th>
                                        <th>Vendor Address</th>
                                        <th>Location Name</th>
                                        <th>Quantity</th>
                                        <th>Unit Cost</th>
                                        <th>Currency</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Microsoft Office</td>
                                        <td>Microsoft</td>
                                        <td>Microsoft Inc</td>
                                        <td>sales@microsoft.com</td>
                                        <td>+1-425-882-8080</td>
                                        <td>One Microsoft Way, Redmond, WA</td>
                                        <td>Lagos</td>
                                        <td>10</td>
                                        <td>500.00</td>
                                        <td>USD</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive mt-2">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Renewal Date (DD/MM/YYYY)</th>
                                        <th>Purchase Date (DD/MM/YYYY)</th>
                                        <th>License Key</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>20/12/2026</td>
                                        <td>20/12/2025</td>
                                        <td>XXXX-XXXX-XXXX-XXXX</td>
                                        <td>Sample remark</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-exclamation-triangle"></i> Important Notes</h5>
                        <ul class="mb-0">
                            <li><strong>Date Format:</strong> Must be DD/MM/YYYY (e.g., 20/12/2025)</li>
                            <li><strong>Currency:</strong> Only accept: NGN, USD, INR, EUR, GBP</li>
                            <li><strong>Required Fields:</strong> Software Name, OEM, Vendor Name, Location Name, Renewal Date are mandatory</li>
                            <li><strong>No empty rows:</strong> Remove any blank rows before importing</li>
                            <li><strong>File format:</strong> Save as .xlsx, .xls, or .csv</li>
                            <li><strong>VAT:</strong> 7.5% will be automatically added to the total cost during import</li>
                        </ul>
                    </div>

                    <!-- Back Button -->
                    <div class="text-center mt-4">
                        <a href="{{ route('inventory.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Back to Inventory
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection