<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $reportTitle }}</title>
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
        .info {
            background: #ecf0f1;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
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
        .expired {
            color: #e74c3c;
            font-weight: bold;
        }
        .expiring {
            color: #f39c12;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #7f8c8d;
            border-top: 1px solid #bdc3c7;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <h1>{{ $reportTitle }}</h1>
    
    <div class="info">
        <strong>Report Generated:</strong> {{ $generatedAt }}<br>
        <strong>Total Licenses Found:</strong> {{ count($licenses) }}<br>
        <strong>Days Range:</strong> Next {{ $days }} days
    </div>

    @if(count($licenses) > 0)
        <table>
            <thead>
                <tr>
                    <th>Software Name</th>
                    <th>Vendor</th>
                    <th>Location</th>
                    <th>License Key</th>
                    <th>Renewal Date</th>
                    <th>Days Remaining</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($licenses as $license)
                    <tr>
                        <td>{{ $license->software->name ?? 'N/A' }}</td>
                        <td>{{ $license->vendor->name ?? 'N/A' }}</td>
                        <td>{{ $license->location->name ?? 'N/A' }}</td>
                        <td>{{ substr($license->license_key ?? '', 0, 20) }}...</td>
                        <td>{{ $license->renewal_date->format('Y-m-d') }}</td>
                        <td>
                            @php
                                $daysRemaining = now()->diffInDays($license->renewal_date, false);
                            @endphp
                            <strong>{{ $daysRemaining }}</strong>
                        </td>
                        <td>
                            @if($license->isExpired())
                                <span class="expired">EXPIRED</span>
                            @else
                                <span class="expiring">EXPIRING SOON</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p><strong>No expiring licenses found in the next {{ $days }} days.</strong></p>
    @endif

    <div class="footer">
        <p>This is an auto-generated report from Software License Tracker.</p>
    </div>
</body>
</html>