<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Software Inventory Report</title>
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
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 20px 0;
        }
        .summary-card {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .summary-card h3 {
            margin: 0;
            color: #7f8c8d;
            font-size: 14px;
        }
        .summary-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #3498db;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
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
        .status-active { color: green; font-weight: bold; }
        .status-expiring { color: orange; font-weight: bold; }
        .status-expired { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>📊 Software Inventory Report</h1>
    
    <div class="summary">
        <div class="summary-card">
            <h3>Total Software</h3>
            <div class="number">{{ count($licenses) }}</div>
        </div>
        <div class="summary-card">
            <h3>Active</h3>
            <div class="number">{{ $active }}</div>
        </div>
        <div class="summary-card">
            <h3>Expiring Soon</h3>
            <div class="number">{{ $expiring }}</div>
        </div>
        <div class="summary-card">
            <h3>Expired</h3>
            <div class="number">{{ $expired }}</div>
        </div>
    </div>

    <h2>💰 Total Cost: ${{ number_format($totalCost ?? 0, 2) }}</h2>

    @if(count($licenses) > 0)
        <table>
            <thead>
                <tr>
                    <th>Software</th>
                    <th>Vendor</th>
                    <th>Location</th>
                    <th>Quantity</th>
                    <th>Unit Cost</th>
                    <th>Total Cost</th>
                    <th>Renewal Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($licenses as $license)
                    <tr>
                        <td>{{ $license->software->name ?? 'N/A' }}</td>
                        <td>{{ $license->vendor->name ?? 'N/A' }}</td>
                        <td>{{ $license->location->name ?? 'N/A' }}</td>
                        <td>{{ $license->quantity }}</td>
                        <td>${{ number_format($license->unit_cost ?? 0, 2) }}</td>
                        <td>${{ number_format($license->total_cost ?? 0, 2) }}</td>
                        <td>{{ $license->renewal_date->format('Y-m-d') }}</td>
                        <td>
                            @if($license->isExpired())
                                <span class="status-expired">EXPIRED</span>
                            @elseif($license->isExpiringSoon())
                                <span class="status-expiring">EXPIRING</span>
                            @else
                                <span class="status-active">ACTIVE</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p><strong>No software licenses found.</strong></p>
    @endif

    <p style="margin-top: 30px; color: #7f8c8d; border-top: 1px solid #bdc3c7; padding-top: 10px;">
        Generated: {{ $generatedAt }}
    </p>
</body>
</html>