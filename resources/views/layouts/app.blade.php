<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .app-shell {
                min-height: 100vh;
                background: linear-gradient(180deg, #f8fbff 0%, #f3f7fd 100%);
            }

            .app-header-wrap {
                padding: 24px 16px 8px;
            }

            .app-header-shell {
                max-width: 980px;
                margin: 0 auto;
            }

            .app-header-card {
                position: relative;
                overflow: hidden;
                padding: 28px 28px 22px;
                border: 1px solid #dbe7ff;
                border-radius: 20px;
                background:
                    radial-gradient(circle at bottom left, rgba(191, 219, 254, 0.78), transparent 30%),
                    radial-gradient(circle at top right, rgba(96, 165, 250, 0.22), transparent 34%),
                    linear-gradient(135deg, #eff6ff 0%, #ffffff 58%, #f8fbff 100%);
                box-shadow: 0 14px 36px rgba(37, 99, 235, 0.08);
            }

            .app-header-card::before {
                content: '';
                position: absolute;
                top: -70px;
                right: -60px;
                width: 180px;
                height: 180px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.42);
                border: 1px solid rgba(219, 234, 254, 0.95);
            }

            .app-header-card::after {
                content: '';
                position: absolute;
                left: 26px;
                top: 20px;
                width: 72px;
                height: 4px;
                border-radius: 999px;
                background: linear-gradient(90deg, #2563eb 0%, #93c5fd 100%);
                box-shadow: 0 8px 22px rgba(37, 99, 235, 0.24);
            }

            .app-header-card > * {
                position: relative;
                z-index: 1;
            }

            .app-header-card h1,
            .app-header-card h2,
            .app-header-card h3 {
                margin: 14px 0 6px;
                color: #16325c;
                font-weight: 800;
                letter-spacing: -0.03em;
            }

            .app-header-card p {
                margin: 0;
                color: #5f728c;
                line-height: 1.7;
            }

            .app-header-card .header-kicker,
            .app-header-card .app-header-kicker {
                display: inline-flex;
                align-items: center;
                padding: 6px 12px;
                border-radius: 999px;
                background: #dbeafe;
                color: #1d4ed8;
                font-size: 12px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.08em;
            }

            .app-main-wrap {
                padding: 24px 16px 32px;
            }

            .app-main-shell {
                max-width: 1280px;
                margin: 0 auto;
            }

            @media (min-width: 640px) {
                .app-header-wrap,
                .app-main-wrap {
                    padding-left: 24px;
                    padding-right: 24px;
                }
            }

            @media (min-width: 1024px) {
                .app-header-wrap,
                .app-main-wrap {
                    padding-left: 32px;
                    padding-right: 32px;
                }
            }

            @media (max-width: 768px) {
                .app-header-card {
                    padding: 20px;
                    border-radius: 18px;
                }

                .app-header-card::before {
                    width: 140px;
                    height: 140px;
                    top: -50px;
                    right: -50px;
                }

                .app-header-card::after {
                    left: 20px;
                    top: 16px;
                    width: 56px;
                }

                .app-main-wrap {
                    padding-top: 20px;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="app-shell">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="app-header-wrap">
                    <div class="app-header-shell">
                        <div class="app-header-card">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endif

            <main class="app-main-wrap">
                <div class="app-main-shell">
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
