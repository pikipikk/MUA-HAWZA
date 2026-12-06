<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'MUA HAWZA')) — Makeup Artist &amp; Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @view-transition {
            navigation: auto;
        }

        :root {
            --mua-cream: #FDF4F2;
            --mua-blush: #F2C9C4;
            --mua-rose: #C9807C;
            --mua-gold: #B8935A;
            --mua-espresso: #3B2A2A;
        }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--mua-cream);
            color: var(--mua-espresso);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .public-main {
            flex: 1;
        }

        .font-display { font-family: 'Cormorant Garamond', Georgia, serif; }
        .public-alert-wrap { max-width: 1280px; width:100%; margin:0 auto; padding:24px 24px 0; }
        .public-alert {
            display:flex; align-items:center; justify-content:space-between; gap:12px;
            border-radius:14px; background:#fff; padding:14px 20px; color:var(--mua-espresso);
            font-size:14px; box-shadow:0 1px 3px rgba(0,0,0,.08);
        }
        .public-alert-success { border:1px solid rgba(184,147,90,.4); }
        .public-alert-error { border:1px solid var(--mua-rose); background:rgba(242,201,196,.4); }
        .public-alert-status { border:1px solid var(--mua-blush); }
        .alert-icon {
            width:28px; height:28px; display:inline-flex; align-items:center; justify-content:center;
            flex-shrink:0; border-radius:50%; background:rgba(242,201,196,.6); color:var(--mua-gold);
        }
        .alert-close { border:0; background:transparent; color:rgba(59,42,42,.55); font-size:20px; line-height:1; }
        @media (max-width: 575.98px) {
            .public-alert-wrap { padding:20px 16px 0; }
            .public-alert { padding:12px 14px; }
        }

        /* Penyesuaian layar HP */
        @media (max-width: 575.98px) {
            .auth-section {
                padding: 1.25rem 0 2rem;
            }

            .auth-card {
                border-radius: 1rem;
            }

            .auth-form-wrap {
                padding: 1.5rem 1.15rem;
            }

            .auth-panel {
                padding: 1.5rem 1.15rem;
                gap: 1.5rem;
            }

            .auth-panel-title {
                font-size: 1.8rem;
            }

            .auth-password .auth-input.form-control {
                padding-right: 5.5rem;
            }

            .auth-toggle {
                right: .35rem;
                font-size: .7rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    @if (session('success') || session('error') || session('status'))
        <div class="public-alert-wrap">
            @if (session('success'))
                <div role="alert" class="public-alert public-alert-success">
                    <div class="d-flex align-items-center gap-3">
                        <span class="alert-icon">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="fw-semibold">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="public-alert public-alert-error mt-2">
                    <span class="fw-semibold">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('status'))
                <div role="alert" class="public-alert public-alert-status mt-2">
                    <span class="fw-semibold">{{ session('status') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="alert-close" aria-label="Tutup">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main class="public-main">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>