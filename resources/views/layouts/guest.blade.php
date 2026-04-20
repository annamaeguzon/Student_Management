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
            .auth-shell {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 32px 16px;
                background:
                    radial-gradient(circle at top left, rgba(191, 219, 254, 0.55), transparent 26%),
                    radial-gradient(circle at bottom right, rgba(219, 234, 254, 0.9), transparent 30%),
                    linear-gradient(180deg, #f8fbff 0%, #eff5fd 100%);
            }

            .auth-shell-inner {
                width: 100%;
                max-width: 1100px;
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(320px, 460px);
                gap: 28px;
                align-items: center;
            }

            .auth-brand-panel {
                padding: 20px 10px 20px 0;
            }

            .auth-brand-badge {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 8px 14px;
                border-radius: 999px;
                background: rgba(219, 234, 254, 0.9);
                color: #1d4ed8;
                font-size: 12px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.12em;
            }

            .auth-brand-title {
                margin: 18px 0 10px;
                font-size: clamp(32px, 4vw, 48px);
                line-height: 1;
                font-weight: 900;
                letter-spacing: -0.05em;
                color: #183153;
            }

            .auth-brand-text {
                max-width: 520px;
                margin: 0;
                font-size: 16px;
                line-height: 1.8;
                color: #60738d;
            }

            .auth-card {
                position: relative;
                overflow: hidden;
                border: 1px solid #dbe7ff;
                border-radius: 28px;
                background:
                    radial-gradient(circle at top right, rgba(191, 219, 254, 0.4), transparent 28%),
                    linear-gradient(180deg, #ffffff 0%, #fdfefe 100%);
                padding: 32px 28px;
                box-shadow: 0 24px 60px rgba(37, 99, 235, 0.10);
            }

            .auth-card::before {
                content: '';
                position: absolute;
                top: -60px;
                right: -40px;
                width: 150px;
                height: 150px;
                border-radius: 999px;
                background: rgba(219, 234, 254, 0.55);
            }

            .auth-card > * {
                position: relative;
                z-index: 1;
            }

            @media (max-width: 960px) {
                .auth-shell-inner {
                    max-width: 480px;
                    grid-template-columns: 1fr;
                }

                .auth-brand-panel {
                    padding: 0;
                    text-align: center;
                }

                .auth-brand-text {
                    margin: 0 auto;
                }

                .auth-card {
                    padding: 26px 22px;
                    border-radius: 24px;
                }
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="auth-shell">
            <div class="auth-shell-inner">
                <div class="auth-brand-panel">
                    <div class="auth-brand-badge">Student Management</div>
                    <h1 class="auth-brand-title">Simple access for your school system.</h1>
                    <p class="auth-brand-text">
                        Sign in or create an account to manage student records in a clean and organized workspace.
                    </p>
                </div>

                <div class="auth-card">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
