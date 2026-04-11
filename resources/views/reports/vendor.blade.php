<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vendor Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        h1 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        h3 {
            color: #34495e;
            margin-top: 20px;
            padding: 10px;
            background: #ecf0f1;
            border-left: 4px solid #3498db;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table th {
            background: #3498db;
            color: white;
            padding: 10px;
            text-align: left;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>🏢 Vendor Report</h1>
    <p><strong>Generated:</strong> {{ $generatedAt }}</p>

    @php
        $licensesByVendor = $licenses->groupBy('vendor_id');
    @endphp

    @forelse($licensesByVendor as $vendorId => $vendorLicenses)
        @php
            $vendor = $vendorLicenses->first()->vendor;
        @endphp
        
        <h3>{{ $vendor->name ?? 'Unknown Vendor' }}</h3>
        
        <table>
            <thead>
                <tr>
                    <th>Software</th>
                    <th>Location</th>
                    <th>Quantity</th>
                    <th>Total Cost</th>
                    <th>Renewal Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vendorLicenses as $license)
                    <tr>
                        <td>{{ $license->software->name ?? 'N/A' }}</td>
                        <td>{{ $license->location->name ?? 'N/A' }}</td>
                        <td>{{ $license->quantity }}</td>
                        <td>${{ number_format($license->total_cost ?? 0, 2) }}</td>
                        <td>{{ $license->renewal_date->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @empty
        <p><strong>No vendors found.</strong></p>
    @endforelse
</body>
</html>