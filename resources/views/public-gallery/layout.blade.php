<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="description" content="@yield('meta-description', 'Galeri dokumentasi resmi SMKN 1 Krangkeng.')">
    <meta name="theme-color" content="#0D2B1D">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('page-title', 'Galeri Publik') · Galeri Sekolah SMKN 1 Krangkeng</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dancing-script:600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --smkn-kretek: #1F5C3D;
            --smkn-kretek-deep: #0D2B1D;
            --smkn-kretek-mid: #2E7D52;
            --smkn-kretek-soft: #E7F4ED;
            --smkn-gold: #F4C84A;
            --smkn-gold-deep: #C99A1B;
            --smkn-cream: #FBF8F0;
        }
        html { scroll-behavior: smooth; }
        body { background: var(--smkn-cream); }
        .font-display { letter-spacing: -0.03em; }
        .font-script { font-family: 'Dancing Script', 'Brush Script MT', cursive; letter-spacing: 0; text-shadow: 0 4px 24px rgba(0, 0, 0, .35); }
        .dot-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgba(244, 200, 74, .22) 1px, transparent 0);
            background-size: 26px 26px;
        }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; left: 1rem; right: 1rem; bottom: .3rem; height: 2px; background: var(--smkn-gold); transform: scaleX(0); transform-origin: left; transition: transform .25s ease; }
        .nav-link:hover::after, .nav-link[aria-current="page"]::after { transform: scaleX(1); }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .nav-link::after { transition: none; }
        }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">
    <div class="flex min-h-screen flex-col">
        @include('components.public-navbar')

        <main class="mx-auto w-full max-w-7xl flex-1 space-y-10 px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-[color:var(--smkn-kretek-deep)] pb-10 pt-2 text-center">
            <div class="mx-auto max-w-7xl border-t border-[color:var(--smkn-gold)]/25 px-4 pt-8 sm:px-6 lg:px-8">
                <p class="text-sm font-bold text-white">Galeri Sekolah · <span class="text-[color:var(--smkn-gold)]">SMKN 1 Krangkeng</span></p>
                <p class="mt-1 text-xs text-white/55">Dokumentasi kegiatan dan karya warga sekolah</p>
                <p class="mt-4 text-xs text-white/35">© {{ date('Y') }} SMKN 1 Krangkeng. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>
