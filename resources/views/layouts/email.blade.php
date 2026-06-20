<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .email-header {
            background-color: #1e293b;
            padding: 30px 40px;
            text-align: center;
        }
        .email-header img {
            max-height: 50px;
            border: none;
        }
        .email-header h1 {
            color: #ffffff;
            font-size: 24px;
            margin: 10px 0 0;
            font-weight: 700;
        }
        .email-body {
            padding: 40px;
            color: #333333;
            font-size: 16px;
            line-height: 1.6;
        }
        .email-body h2 {
            color: #1e293b;
            font-size: 22px;
            margin-top: 0;
        }
        .email-body p {
            margin: 0 0 16px;
        }
        .email-button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #0d9488;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 15px;
        }
        .email-button:hover {
            background-color: #0f766e;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 30px 40px;
            text-align: center;
            font-size: 13px;
            color: #6c757d;
        }
        .email-footer a {
            color: #0d9488;
            text-decoration: none;
        }
        .email-footer .social-links {
            margin: 15px 0;
        }
        .email-footer .social-links a {
            display: inline-block;
            margin: 0 8px;
        }
        .email-divider {
            border: none;
            border-top: 1px solid #e9ecef;
            margin: 24px 0;
        }
        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
        }
        .order-table th {
            background-color: #f8f9fa;
            padding: 10px 12px;
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #6c757d;
            border-bottom: 2px solid #e9ecef;
        }
        .order-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }
        .order-table tr:last-child td {
            border-bottom: none;
        }
        .text-primary { color: #0d9488; }
        .text-success { color: #198754; }
        .text-danger { color: #dc3545; }
        .text-muted { color: #6c757d; }
        .mt-2 { margin-top: 8px; }
        .mb-2 { margin-bottom: 8px; }
        .text-center { text-align: center; }
        .font-weight-bold { font-weight: 700; }
    </style>
</head>
<body>
    <table width="100%" cellpadding="0" cellspacing="0" bgcolor="#f4f4f4">
        <tr>
            <td align="center" style="padding: 40px 10px;">
                <table class="email-container" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="email-header">
                            <img src="{{ asset('images/logo-white.png') }}" alt="{{ config('app.name') }}">
                            <h1>{{ config('app.name') }}</h1>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-body">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td class="email-footer">
                            <div class="social-links">
                                <a href="#"><img src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/facebook.svg" width="20" alt="Facebook" style="border:0;"></a>
                                <a href="#"><img src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/twitter.svg" width="20" alt="Twitter" style="border:0;"></a>
                                <a href="#"><img src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/instagram.svg" width="20" alt="Instagram" style="border:0;"></a>
                                <a href="#"><img src="https://cdn.jsdelivr.net/npm/simple-icons@latest/icons/youtube.svg" width="20" alt="YouTube" style="border:0;"></a>
                            </div>
                            <p>
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.<br>
                                If you have any questions, please <a href="mailto:{{ config('mail.from.address') }}">contact us</a>.
                            </p>
                            <p class="text-muted" style="font-size: 11px;">
                                You are receiving this email because you have an account with {{ config('app.name') }}.<br>
                                If you did not request this email, please ignore it.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
