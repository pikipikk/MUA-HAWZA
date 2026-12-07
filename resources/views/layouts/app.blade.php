<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'MUA HAWZA')) — Makeup Artist &amp; Home Service</title>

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

        @keyframes hawzaPageEnter {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body.page-transition-home .public-main,
        body.page-transition-portfolio .public-main {
            animation: hawzaPageEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @media (prefers-reduced-motion: reduce) {
            body.page-transition-home .public-main,
            body.page-transition-portfolio .public-main {
                animation: none;
            }
        }

        /* Floating WhatsApp Button */
        .floating-whatsapp {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 1050;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 20px;
            background: #25D366;
            color: #fff;
            border-radius: 50px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 5px 18px rgba(37, 211, 102, 0.35);
            transition: all 0.25s ease;
        }

        .floating-whatsapp:hover {
            background: #1ebe5d;
            color: #fff;
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(37, 211, 102, 0.4);
        }

        .floating-whatsapp svg {
            width: 23px;
            height: 23px;
            flex-shrink: 0;
        }

        @media (max-width: 575.98px) {
            .floating-whatsapp {
                right: 16px;
                bottom: 18px;
                padding: 12px 16px;
                font-size: 13px;
            }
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
<body class="@yield('body_class')">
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

    {{-- Floating WhatsApp Button --}}
    <a
        href="https://wa.me/{{ config('booking.wa_number') }}?text={{ urlencode('Halo MUA HAWZA, saya ingin bertanya mengenai layanan makeup.') }}"
        class="floating-whatsapp"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Hubungi MUA HAWZA melalui WhatsApp"
    >
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.08 0C5.5 0 .15 5.35.15 11.93c0 2.1.55 4.16 1.6 5.97L.05 24l6.25-1.64a11.9 11.9 0 0 0 5.77 1.47h.01c6.58 0 11.93-5.35 11.93-11.93 0-3.19-1.24-6.19-3.49-8.42ZM12.08 21.8h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.71.97.99-3.62-.23-.37a9.88 9.88 0 0 1-1.52-5.26c0-5.45 4.44-9.89 9.89-9.89a9.83 9.83 0 0 1 7 2.9 9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.86-9.9 9.86Zm5.43-7.4c-.3-.15-1.77-.87-2.05-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.03-.53-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.79.38-.27.3-1.04 1.02-1.04 2.49 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.21 5.09 4.5.71.31 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z"/>
        </svg>
        <span>Hubungi Kami</span>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>