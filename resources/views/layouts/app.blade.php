<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SnapShot')</title>
    <style>
        :root {
            --bg: #ffffff;
            --surface: #ffffff;
            --surface-2: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --accent: #8a5fd5;
            --accent-hover: #7348c2;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --success: #16a34a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.2px;
        }
        .brand-mark {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 28px 24px 48px;
        }
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }
        .page-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .btn:hover { background: #f1f5f9; }
        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
        }
        .btn-danger {
            background: #ffffff;
            border-color: rgba(220, 38, 38, 0.35);
            color: var(--danger);
        }
        .btn-danger:hover {
            background: var(--danger);
            border-color: var(--danger);
            color: #fff;
        }
        .btn-sm { padding: 6px 10px; font-size: 12px; border-radius: 6px; }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid var(--border);
            background: var(--surface-2);
        }
        .alert-success {
            border-color: #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }
        .alert-error {
            border-color: #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        .input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--text);
            font-size: 14px;
            outline: none;
        }
        .input:focus { border-color: var(--accent); }
        .form-error {
            margin-top: 6px;
            font-size: 12.5px;
            color: var(--danger);
        }
        @stack('styles')
    </style>
    @stack('head')
</head>
<body>
    @yield('body')
    @stack('scripts')
</body>
</html>
