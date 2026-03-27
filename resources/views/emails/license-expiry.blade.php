<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: #e74c3c;
            color: #fff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
        }
        .header p {
            margin: 10px 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .body {
            padding: 30px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .info-table th,
        .info-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .info-table th {
            background: #f8f8f8;
            color: #555;
            font-size: 13px;
            width: 40%;
        }
        .info-table td {
            color: #333;
            font-weight: bold;
        }
        .action-box {
            background: #f8f9fa;
            border-left: 4px solid #e74c3c;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .action-box h3 {
            margin: 0 0 8px;
            color: #333;
            font-size: 16px;
        }
        .action-box p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }
        .footer {
            background: #f8f8f8;
            padding: 20px 30px;
            text-align: center;
            color: #999;
            font-size: 12px;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
<div class="container">

    {{-- Header --}}
    <div class="header">
        <h1>
            {{ $daysLeft <= 7 ? '🚨' : '⚠️' }}
            License Expiry Notice
        </h1>
        <p>
            Your license expires in
            <strong>{{ $daysLeft }} day{{ $daysLeft == 1 ? '' : 's' }}</strong>
        </p>
    </div>

    {{-- Body --}}
    <div class="body">

        <p style="color:#333; font-size:15px;">
            Dear Administrator,<br><br>
            This is an automated reminder that your
            <strong>Snipe-IT license</strong> is expiring soon.
            Please renew your license to avoid disruption.
        </p>

        {{-- License Details --}}
        <table class="info-table">
            <tr>
                <th>Client ID</th>
                <td>{{ $clientId }}</td>
            </tr>
            <tr>
                <th>Plan</th>
                <td>{{ strtoupper($plan) }}</td>
            </tr>
            <tr>
                <th>Expiry Date</th>
                <td style="color:#e74c3c;">{{ $expiryDate }}</td>
            </tr>
            <tr>
                <th>Days Remaining</th>
                <td style="color:#e74c3c;">
                    <strong>{{ $daysLeft }} day{{ $daysLeft == 1 ? '' : 's' }}</strong>
                </td>
            </tr>
        </table>

        {{-- Action --}}
        <div class="action-box">
            <h3>🔑 What to do?</h3>
            <p>
                Contact your vendor to get a new license key,
                then go to <strong>Settings → License Manager</strong>
                and enter the new key.
            </p>
        </div>

        {{-- Final Warning --}}
        @if($daysLeft <= 1)
            <div style="
                background:#ffeaea;
                border:2px solid #e74c3c;
                border-radius:8px;
                padding:15px;
                text-align:center;
                margin:15px 0;
            ">
                🚨 <strong style="color:#e74c3c;">
                    FINAL WARNING! License expires tomorrow!
                </strong>
            </div>
        @endif

    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>This is an automated email from your Snipe-IT License System.</p>
        <p>Please do not reply to this email.</p>
        <p>&copy; {{ date('Y') }} — All rights reserved</p>
    </div>

</div>
</body>
</html>
