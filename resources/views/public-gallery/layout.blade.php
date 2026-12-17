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
        <header id="public-site-header" class="sticky top-0 z-30 border-b border-[color:var(--smkn-gold)]/25 bg-[color:var(--smkn-kretek-deep)]/97 backdrop-blur-xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-3">
                    <img src="{{ asset('images/crest-smkn1-krangkeng.webp') }}" alt="Lambang SMKN 1 Krangkeng" width="48" height="52" decoding="async" class="h-12 w-12 shrink-0 object-contain transition group-hover:-rotate-3">
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-extrabold tracking-[0.1em] text-white">GALERI SEKOLAH</span>
                        <span class="mt-0.5 block truncate text-xs font-medium text-[color:var(--smkn-gold)]">SMKN 1 Krangkeng</span>
                    </span>
                </a>

                <nav class="flex shrink-0 items-center gap-1 sm:gap-2" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}" class="nav-link hidden rounded-full px-4 py-2.5 text-sm font-semibold text-white/90 transition hover:text-white sm:inline-block">Beranda</a>
                    <a href="{{ route('public.gallery.index') }}"
                       @if (request()->routeIs('public.gallery.*')) aria-current="page" @endif
                       class="nav-link rounded-full px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('public.gallery.*') ? 'text-[color:var(--smkn-gold)]' : 'text-white/90 hover:text-white' }}">
                        Galeri
                    </a>

                    {{-- Tombol masuk: icon saja --}}
                    @auth
                        <a href="{{ route('dashboard') }}" title="Dashboard" aria-label="Dashboard"
                           class="ml-1 flex h-11 w-11 items-center justify-center rounded-full bg-[color:var(--smkn-gold)] text-[color:var(--smkn-kretek-deep)] shadow-lg shadow-black/20 transition hover:-translate-y-0.5 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        </a>
                    @else
                        <a href="{{ Route::has('login') ? route('login') : route('dashboard') }}" title="Masuk" aria-label="Masuk"
                           class="ml-1 flex h-11 w-11 items-center justify-center rounded-full bg-[color:var(--smkn-gold)] text-[color:var(--smkn-kretek-deep)] shadow-lg shadow-black/20 transition hover:-translate-y-0.5 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h3a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-3"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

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
