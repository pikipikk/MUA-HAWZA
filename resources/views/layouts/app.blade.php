<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'MUA HAWZA')) — Makeup Artist & Beauty Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            serif: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                        },
                        colors: {
                            'mua-cream': '#FDF4F2',
                            'mua-blush': '#F2C9C4',
                            'mua-rose': '#C9807C',
                            'mua-gold': '#B8935A',
                            'mua-espresso': '#3B2A2A',
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        :root {
            --mua-cream: #FDF4F2;
            --mua-blush: #F2C9C4;
            --mua-rose: #C9807C;
            --mua-gold: #B8935A;
            --mua-espresso: #3B2A2A;
        }
        body {
            background-color: #FDF4F2;
            color: #3B2A2A;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .font-display {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#FDF4F2] text-[#3B2A2A] antialiased selection:bg-[#F2C9C4] selection:text-[#3B2A2A]">
    @include('partials.navbar')

    @if (session('success') || session('error') || session('status'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            @if (session('success'))
                <div role="alert" class="flex items-center justify-between gap-3 rounded-2xl border border-[#B8935A]/40 bg-white px-5 py-3.5 text-sm text-[#3B2A2A] shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F2C9C4]/60 text-[#3B2A2A]">
                            <svg class="h-4 w-4 text-[#B8935A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-[#3B2A2A]/50 hover:text-[#3B2A2A] text-lg leading-none" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mt-2 flex items-center justify-between gap-3 rounded-2xl border border-[#C9807C] bg-[#F2C9C4]/40 px-5 py-3.5 text-sm text-[#3B2A2A] shadow-sm">
                    <span class="font-medium">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-[#3B2A2A]/50 hover:text-[#3B2A2A] text-lg leading-none" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('status'))
                <div role="alert" class="mt-2 flex items-center justify-between gap-3 rounded-2xl border border-[#F2C9C4] bg-white px-5 py-3.5 text-sm text-[#3B2A2A] shadow-sm">
                    <span class="font-medium">{{ session('status') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-[#3B2A2A]/50 hover:text-[#3B2A2A] text-lg leading-none" aria-label="Tutup">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
    