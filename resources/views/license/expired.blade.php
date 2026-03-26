<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>App Zentory - License Expired</title>

<style>

body {
    margin: 0;
    padding: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.card {
    background: white;
    width: 520px;
    max-width: 90%;
    padding: 40px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 25px 50px rgba(0,0,0,0.4);
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #2563eb;
    margin-bottom: 10px;
}

.icon {
    font-size: 65px;
    color: #ef4444;
}

h1 {
    color: #ef4444;
    margin-top: 15px;
}

.message {
    margin-top: 15px;
    font-size: 16px;
    color: #374151;
}

.info-box {
    margin-top: 25px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    padding: 15px;
    border-radius: 8px;
    color: #991b1b;
}

.footer {
    margin-top: 25px;
    font-size: 14px;
    color: #6b7280;
    border-top: 1px solid #e5e7eb;
    padding-top: 15px;
}

.btn {
    margin-top: 25px;
    display: inline-block;
    padding: 12px 24px;
    background: #2563eb;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
}

.btn:hover {
    background: #1d4ed8;
}

</style>

</head>

<body>

<div class="card">

<div class="logo">
Zentory
</div>

<div class="icon">
⚠
</div>

<h1>Subscription Expired</h1>

<p class="message">
Your license has expired and access to this system is currently restricted.
Please renew your subscription to continue using <b> Zentory</b>.
</p>

<div class="info-box">

Customer: <b>{{ $customer ?? 'Local' }}</b><br><br>

License Expired On:<br>
<b>{{ $expiry ?? '26/01/01' }}</b>

</div>

<a href="#" class="btn">
Contact Support
</a>

<div class="footer">

Support Email:<br>
support@zentory.com

<br><br>

© {{ date('Y') }} App Zentory

</div>

</div>

</body>

</html>