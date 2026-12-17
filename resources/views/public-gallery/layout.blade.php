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
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700,800&family=playfair-display:500,600,700&display=swap" rel="stylesheet">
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
            --gallery-ink: #17241c;
            --gallery-muted: #6f786f;
            --gallery-line: rgba(23, 36, 28, .12);
        }
        html { scroll-behavior: smooth; }
        body {
            background: var(--smkn-cream);
            color: var(--gallery-ink);
            font-family: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .font-editorial {
            font-family: 'Playfair Display', Georgia, serif;
            letter-spacing: -.035em;
        }
        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: .3rem;
            height: 2px;
            background: var(--smkn-gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .25s ease;
        }
        .nav-link:hover::after,
        .nav-link[aria-current="page"]::after { transform: scaleX(1); }
        .gallery-kicker {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            color: var(--smkn-kretek);
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .19em;
            line-height: 1.2;
            text-transform: uppercase;
        }
        .gallery-kicker::before {
            content: '';
            display: block;
            width: 1.75rem;
            height: 1px;
            background: var(--smkn-gold-deep);
        }
        .gallery-image {
            background: linear-gradient(135deg, #e7f4ed, #d7e4d8);
        }
        .gallery-image img { transition: transform .7s cubic-bezier(.2, .8, .2, 1); }
        .gallery-image:hover img { transform: scale(1.035); }
        .gallery-card-link:focus-visible,
        .gallery-image:focus-visible {
            outline: 3px solid var(--smkn-gold);
            outline-offset: 4px;
        }
        .gallery-rule { border-color: var(--gallery-line); }
        .gallery-pagination nav { display: flex; justify-content: center; }
        .gallery-pagination nav > div:first-child { display: none; }
        .gallery-pagination nav > div:last-child { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem; }
        .gallery-pagination a,
        .gallery-pagination span[aria-current],
        .gallery-pagination span[aria-disabled] {
            display: inline-flex;
            min-width: 2.5rem;
            min-height: 2.5rem;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--gallery-line);
            border-radius: 999px;
            background: white;
            padding: .4rem .75rem;
            color: var(--smkn-kretek-deep);
            font-size: .8rem;
            font-weight: 700;
        }
        .gallery-pagination span[aria-current] {
            border-color: var(--smkn-kretek);
            background: var(--smkn-kretek);
            color: white;
        }
        .gallery-pagination a:hover { border-color: var(--smkn-gold); background: #fff9e7; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .nav-link::after,
            .gallery-image img { transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    <div class="flex min-h-screen flex-col">
        @include('components.public-navbar')

        <main class="mx-auto w-full max-w-7xl flex-1 space-y-14 px-4 py-8 sm:px-6 sm:py-10 lg:space-y-16 lg:px-8 lg:py-12">
            @if (session('status'))
                <div role="status" class="border-l-4 border-[color:var(--smkn-gold)] bg-white px-5 py-4 text-sm text-[color:var(--smkn-kretek-deep)] shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="mt-12 bg-[color:var(--smkn-kretek-deep)] pb-9 pt-8 text-center">
            <div class="mx-auto max-w-7xl border-t border-[color:var(--smkn-gold)]/25 px-4 pt-7 sm:px-6 lg:px-8">
                <p class="text-sm font-bold text-white">Galeri Sekolah · <span class="text-[color:var(--smkn-gold)]">SMKN 1 Krangkeng</span></p>
                <p class="mt-1 text-xs text-white/55">Dokumentasi kegiatan dan karya warga sekolah</p>
                <p class="mt-4 text-[11px] text-white/35">© {{ date('Y') }} SMKN 1 Krangkeng. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>