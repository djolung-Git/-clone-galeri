<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0D2B1D">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="description" content="@yield('meta-description', 'Galeri dokumentasi resmi SMKN 1 Krangkeng.')">
    <title>@yield('page-title', 'Galeri Publik') · Galeri Sekolah SMKN 1 Krangkeng</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FBF8F0] text-[#29352D] antialiased">
    <div class="min-h-screen">
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                <a href="{{ route('public.gallery.index') }}" class="group flex min-w-0 items-center gap-3">
                    <img src="{{ asset('images/crest-smkn1-krangkeng.webp') }}" alt="Lambang SMKN 1 Krangkeng" width="48" height="52" decoding="async" class="h-11 w-11 shrink-0 object-contain">
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-extrabold tracking-[0.08em] text-slate-950">GALERI SEKOLAH</span>
                        <span class="mt-0.5 block truncate text-xs font-medium text-slate-500">SMKN 1 Krangkeng</span>
                    </span>
                </a>

                <nav class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('public.gallery.index') }}"
                       class="rounded-full px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('public.gallery.index') ? 'bg-[#E7F4ED] text-[#1F5C3D]' : 'text-slate-600 hover:bg-[#E7F4ED] hover:text-[#1F5C3D]' }}">
                        Galeri
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="rounded-full bg-[#1F5C3D] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0D2B1D]">
                            Dashboard
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="rounded-full bg-[#1F5C3D] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0D2B1D]">
                                Masuk
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl space-y-10 px-4 py-7 sm:px-6 sm:py-10 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')

            <footer class="border-t border-slate-200/90 pt-7 text-center">
                <p class="text-sm font-semibold text-slate-600">Galeri Sekolah · SMKN 1 Krangkeng</p>
                <p class="mt-1 text-xs text-slate-400">Dokumentasi kegiatan dan karya warga sekolah</p>
            </footer>
        </main>
    </div>
</body>
</html>
