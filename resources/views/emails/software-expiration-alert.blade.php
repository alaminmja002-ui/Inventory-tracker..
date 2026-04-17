<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software License Alert</title>
    <style>
        /* CSS styling for the email */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        /* Change header color based on alert type */
        @if($alertType === 'expired')
            .header {
                background: linear-gradient(135deg, #d32f2f 0%, #c62828 100%);
            }
        @elseif($alertType === '1_day')
            .header {
                background: linear-gradient(135deg, #ff6f00 0%, #e65100 100%);
            }
        @elseif($alertType === '7_days')
            .header {
                background: linear-gradient(135deg, #fbc02d 0%, #f57f17 100%);
            }
        @else
            .header {
                background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            }
        @endif
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .content {
            padding: 30px 20px;
        }
        .alert-label {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 15px;
            border-left: 4px solid;
        }
        .details {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #333;
            width: 150px;
        }
        .detail-value {
            color: #666;
            flex-grow: 1;
        }
        .action-box {
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            border-left: 4px solid;
        }
        .action-box.success {
            background-color: #e8f5e9;
            border-color: #4caf50;
        }
        .action-box.warning {
            background-color: #fff3e0;
            border-color: #ff6f00;
        }
        .action-box.danger {
            background-color: #ffebee;
            border-color: #d32f2f;
        }
        .action-box h3 {
            margin-bottom: 8px;
            font-size: 14px;
        }
        .action-box p {
            font-size: 13px;
            line-height: 1.6;
        }
        .footer {
            background-color: #f5f5f5;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e0e0e0;
        }
        .footer p {
            font-size: 12px;
            color: #666;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER SECTION -->
        <div class="header">
            @if($alertType === 'expired')
                <h1>⚠️ LICENSE EXPIRED</h1>
                <p>Immediate Action Required</p>
            @elseif($alertType === '1_day')
                <h1>🚨 EXPIRES TOMORROW</h1>
                <p>Critical - Renewal Needed Immediately</p>
            @elseif($alertType === '7_days')
                <h1>⏱️ EXPIRES IN 1 WEEK</h1>
                <p>Action Required Soon</p>
            @else
                <h1>📋 SOFTWARE LICENSE ALERT</h1>
                <p>Renewal Notice</p>
            @endif
        </div>

        <!-- MAIN CONTENT -->
        <div class="content">
            <!-- WARNING MESSAGE BASED ON ALERT TYPE -->
            @if($alertType === 'expired')
                <div class="action-box danger">
                    <h3>🔴 This software license has EXPIRED</h3>
                    <p>
                        The license for <strong>{{ $software->software->name }}</strong> expired on 
                        <strong>{{ $software->renewal_date->format('M d, Y') }}</strong>. 
                        Continued use may violate licensing agreements. Immediate renewal is required.
                    </p>
                </div>
            @elseif($alertType === '1_day')
                <div class="action-box warning">
                    <h3>🚨 CRITICAL: License expires TOMORROW</h3>
                    <p>
                        <strong>{{ $software->software->name }}</strong> will expire on 
                        <strong>{{ $software->renewal_date->format('M d, Y') }}</strong>. 
                        Please initiate renewal immediately.
                    </p>
                </div>
            @elseif($alertType === '7_days')
                <div class="action-box warning">
                    <h3>⏱️ License expires in 7 days</h3>
                    <p>
                        <strong>{{ $software->software->name }}</strong> will expire on 
                        <strong>{{ $software->renewal_date->format('M d, Y') }}</strong>. 
                        Please plan renewal soon.
                    </p>
                </div>
            @else
                <div class="action-box success">
                    <h3>ℹ️ Software License Renewal Notice</h3>
                    <p>
                        This is a reminder that <strong>{{ $software->software->name }}</strong> 
                        will expire on <strong>{{ $software->renewal_date->format('M d, Y') }}</strong>.
                    </p>
                </div>
            @endif

            <!-- LICENSE DETAILS TABLE -->
            <div class="details">
                <div class="detail-row">
                    <span class="detail-label">Software:</span>
                    <span class="detail-value"><strong>{{ $software->software->name }}</strong></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Vendor:</span>
                    <span class="detail-value">{{ $software->vendor->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Location:</span>
                    <span class="detail-value">{{ $software->location->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">License Key:</span>
                    <span class="detail-value">{{ $software->license_key ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Purchase Date:</span>
                    <span class="detail-value">
                        {{ $software->purchase_date ? $software->purchase_date->format('M d, Y') : 'N/A' }}
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Renewal Date:</span>
                    <span class="detail-value"><strong>{{ $software->renewal_date->format('M d, Y') }}</strong></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Cost:</span>
                    <span class="detail-value">
                        {{ $software->total_cost ? number_format($software->total_cost, 2) . ' ' . $software->currency : 'N/A' }}
                    </span>
                </div>
                @if($software->remark)
                <div class="detail-row">
                    <span class="detail-label">Remarks:</span>
                    <span class="detail-value">{{ $software->remark }}</span>
                </div>
                @endif
            </div>

            <!-- ACTION ITEMS -->
            @if($alertType === 'expired')
                <div class="action-box danger">
                    <h3>Required Actions:</h3>
                    <p>
                        ✓ Contact vendor for license renewal<br>
                        ✓ Update license information in the system<br>
                        ✓ Ensure compliance with licensing agreements<br>
                        ✓ Schedule urgent renewal meeting
                    </p>
                </div>
            @elseif($alertType === '1_day')
                <div class="action-box warning">
                    <h3>Urgent Actions Required:</h3>
                    <p>
                        ✓ Contact vendor immediately<br>
                        ✓ Initiate emergency renewal<br>
                        ✓ Prepare payment for renewal<br>
                        ✓ Update license key once received
                    </p>
                </div>
            @else
                <div class="action-box success">
                    <h3>Recommended Actions:</h3>
                    <p>
                        ✓ Review license terms<br>
                        ✓ Prepare budget for renewal<br>
                        ✓ Contact vendor with renewal request<br>
                        ✓ Track renewal status in system
                    </p>
                </div>
            @endif
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p><strong>Contec Global Software Tracker</strong></p>
            <p>This is an automated notification from your Software Tracker system.</p>
            <p>Generated: {{ now()->format('M d, Y \a\t H:i:s') }}</p>
        </div>
    </div>
</body>
</html>