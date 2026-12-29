<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TradingPlatform | @yield('title')</title>

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #0b1120; color: #e2e8f0; font-family: Arial, sans-serif; }
        header {
            height: 65px; background: #111827; border-bottom: 1px solid #263247;
            display: flex; align-items: center; justify-content: space-between; padding: 0 25px;
        }
        header h2 { margin: 0; }
        .brand { color: #38bdf8; text-decoration: none; }
        .site-nav { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .site-nav a { color: #38bdf8; text-decoration: none; }
        .status { color: #22c55e; font-size: 13px; }
        .inline-form { display: inline; margin: 0; }
        .link-button {
            background: none; border: 1px solid #334155; color: #e2e8f0;
            padding: 5px 10px; border-radius: 5px; cursor: pointer;
        }
        .container { padding: 25px; }
        .card { background: #172235; border: 1px solid #263247; border-radius: 10px; padding: 18px; }
        .muted { color: #94a3b8; }
        .flash { padding: 10px 12px; border-radius: 6px; margin-bottom: 12px; font-size: 14px; }
        .flash.ok { background: #14532d; color: #bbf7d0; }
        .flash.err { background: #7f1d1d; color: #fecaca; }
        label { display: block; margin: 12px 0 6px; color: #e2e8f0; font-weight: bold; }
        input[type=text], input[type=email], input[type=password], input[type=number], select {
            width: 100%; padding: 10px; background: #0b1120; color: #e2e8f0;
            border: 1px solid #334155; border-radius: 6px; font-size: 14px;
        }
        .checkbox { display: flex; align-items: center; gap: 8px; margin-top: 12px; font-size: 14px; }
        .btn-primary {
            width: 100%; margin-top: 16px; padding: 11px; border: none; border-radius: 6px;
            background: #0284c7; color: white; font-weight: bold; cursor: pointer;
        }
        .error-text { color: #fca5a5; font-size: 13px; margin-top: 6px; }
        .wrap-narrow { max-width: 420px; margin: 40px auto; }
    </style>
</head>
<body>
    @include('partials.header')

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
