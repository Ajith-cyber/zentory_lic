<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>License Expired</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #1a1a2e;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #fff;
        }

        .container {
            text-align: center;
            padding: 50px;
            background: #16213e;
            border-radius: 16px;
            border: 2px solid #e74c3c;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 0 40px rgba(231, 76, 60, 0.3);
        }

        .icon {
            font-size: 80px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 32px;
            color: #e74c3c;
            margin-bottom: 10px;
        }

        p {
            color: #aaa;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .message-box {
            background: #0f3460;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 25px;
            color: #f0c040;
            font-size: 14px;
        }

        .contact-box {
            background: #1a1a2e;
            border: 1px solid #444;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .contact-box h3 {
            color: #3498db;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .contact-box p {
            color: #ccc;
            font-size: 14px;
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #2980b9;
        }

        .footer-text {
            margin-top: 25px;
            color: #555;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="icon">🔒</div>

        <h1>License Expired</h1>

        <p>Your application license has expired or is not active.<br>
           Please renew your license to continue using the system.</p>

        @if(session('message'))
            <div class="message-box">
                ⚠️ {{ session('message') }}
            </div>
        @endif

        <div class="contact-box">
            <h3>📞 Contact Your Administrator</h3>
            <p>To renew your license, please contact your system administrator or vendor to get a new license key.</p>
        </div>

        @auth
            @if(auth()->user()->isSuperUser())
                <a href="{{ route('license.index') }}" class="btn">
                    🔑 Go to License Settings
                </a>
            @endif
        @endauth

        <div class="footer-text">
            &copy; {{ date('Y') }} — All rights reserved
        </div>

    </div>
</body>
</html>


