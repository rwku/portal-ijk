<!DOCTYPE html>
<html lang="id" data-theme="{{ $setting->default_theme ?? 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $setting->site_title ?? 'Portal UPT-IJK UNSADA')</title>
    <link rel="icon" type="image/png" href="{{ isset($setting) ? $setting->display_logo_url : asset('images/logo-unsada.png') }}">
    <script>
        (function () {
            var stored = localStorage.getItem('portal-ijk-theme');
            var fallback = @json($setting->default_theme ?? 'dark');
            var theme = (stored === 'light' || stored === 'dark') ? stored : fallback;
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root,
        [data-theme="dark"] {
            --bg: #181920;
            --bg-elevated: #22242e;
            --surface: #262834;
            --surface-hover: #2f3241;
            --surface-subtle: #1e2029;
            --border: #333646;
            --border-strong: #464a5e;
            --ink: #f3f4f6;
            --ink-secondary: #cbd5e1;
            --ink-muted: #94a3b8;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --accent-soft: rgba(59, 130, 246, 0.16);
            --success: #10b981;
            --success-soft: rgba(16, 185, 129, 0.16);
            --warning: #f59e0b;
            --warning-soft: rgba(245, 158, 11, 0.16);
            --danger: #ef4444;
            --danger-soft: rgba(239, 68, 68, 0.16);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.22);
            --shadow-md: 0 10px 30px rgba(0, 0, 0, 0.34);
            --backdrop-overlay: rgba(24, 25, 32, 0.84);
        }

        [data-theme="light"] {
            --bg: #f4f6f9;
            --bg-elevated: #ffffff;
            --surface: #ffffff;
            --surface-hover: #f8fafc;
            --surface-subtle: #eef1f6;
            --border: #dde2ec;
            --border-strong: #cbd3e1;
            --ink: #0f172a;
            --ink-secondary: #334155;
            --ink-muted: #64748b;
            --accent: #1d4ed8;
            --accent-hover: #1e40af;
            --accent-soft: rgba(29, 78, 216, 0.1);
            --success: #059669;
            --success-soft: rgba(5, 150, 105, 0.12);
            --warning: #d97706;
            --warning-soft: rgba(217, 119, 6, 0.12);
            --danger: #dc2626;
            --danger-soft: rgba(220, 38, 38, 0.12);
            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 10px 28px rgba(15, 23, 42, 0.08);
            --backdrop-overlay: rgba(244, 246, 249, 0.88);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--ink);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        a {
            color: inherit;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 15px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, transform 0.12s ease;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-primary {
            background: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-secondary {
            background: var(--surface);
            color: var(--ink);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: var(--surface-hover);
            border-color: var(--border-strong);
        }

        .btn-danger {
            background: var(--danger-soft);
            color: var(--danger);
            border-color: transparent;
        }

        .btn-danger:hover {
            background: var(--danger);
            color: #ffffff;
        }

        .btn-icon {
            width: 38px;
            height: 38px;
            padding: 0;
            border-radius: 9px;
            background: var(--surface);
            color: var(--ink-secondary);
            border: 1px solid var(--border);
        }

        .btn-icon:hover {
            background: var(--surface-hover);
            color: var(--ink);
            border-color: var(--border-strong);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }

        .badge-active {
            background: var(--success-soft);
            color: var(--success);
        }

        .badge-coming_soon {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .badge-maintenance {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .badge-hidden {
            background: var(--surface-subtle);
            color: var(--ink-muted);
            border: 1px solid var(--border);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 18px;
            border: 1px solid var(--border);
        }

        .alert-success {
            background: var(--success-soft);
            color: var(--success);
            border-color: rgba(16, 185, 129, 0.3);
        }

        .alert-warning {
            background: var(--warning-soft);
            color: var(--warning);
            border-color: rgba(245, 158, 11, 0.35);
        }

        .alert-danger {
            background: var(--danger-soft);
            color: var(--danger);
            border-color: rgba(239, 68, 68, 0.35);
        }

        .theme-icon-sun { display: none; }
        .theme-icon-moon { display: inline-flex; }
        [data-theme="dark"] .theme-icon-sun { display: inline-flex; }
        [data-theme="dark"] .theme-icon-moon { display: none; }

        @stack('styles')
    </style>
</head>
<body>
    @yield('body')

    <script>
        function togglePortalTheme() {
            var html = document.documentElement;
            var current = html.getAttribute('data-theme') || 'dark';
            var next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('portal-ijk-theme', next);
        }
    </script>
    @stack('scripts')
</body>
</html>
