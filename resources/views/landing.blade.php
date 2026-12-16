<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="description" content="Galeri dokumentasi resmi SMKN 1 Krangkeng. Setiap momen punya cerita.">
    <meta name="theme-color" content="#FAF7F0">
    <title>Galeri Sekolah SMKN 1 Krangkeng</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --school-terracotta: #A65338;
            --school-terracotta-deep: #873F2D;
            --school-terracotta-soft: #F3E6DE;
            --school-olive: #586448;
            --school-olive-deep: #3F4A35;
            --school-sage: #E8EADF;
            --school-sand: #D9C39A;
            --school-cream: #FAF7F0;
            --school-ink: #342F29;
        }
        .school-page-bg {
            background-image: linear-gradient(125deg, #FBF8F1 0%, #F7F2E8 54%, #EBEEE4 100%);
        }
        .school-glow-clay { background-color: rgba(214, 166, 138, .30); }
        .school-glow-sage { background-color: rgba(194, 202, 174, .38); }
        .school-accent-bg { background-color: var(--school-terracotta); }
        .school-accent-bg-hover:hover { background-color: var(--school-terracotta-deep); }
        .school-accent-text { color: var(--school-terracotta); }
        .school-accent-text-dark { color: var(--school-terracotta-deep); }
        .school-accent-soft { background-color: var(--school-terracotta-soft); }
        .school-accent-soft-hover:hover { background-color: var(--school-terracotta-soft); }
        .school-accent-border-soft { border-color: #E6D3C7; }
        .school-accent-shadow { --tw-shadow-color: rgba(135, 63, 45, .20); }
        .school-olive-bg { background-color: var(--school-olive); }
        .school-olive-text { color: var(--school-olive-deep); }
        .school-olive-soft { background-color: var(--school-sage); }
        .school-olive-border { border-color: #D5DCCB; }

        .gallery-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            visibility: hidden;
            transform: translateX(14px);
            transition: opacity .45s ease, transform .45s ease, visibility .45s;
            pointer-events: none;
        }
        .gallery-slide.is-active {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
            pointer-events: auto;
            z-index: 2;
        }
        .gallery-dot[aria-current="true"] {
            width: 2rem;
            background: var(--school-terracotta);
        }
        @media (prefers-reduced-motion: reduce) {
            .gallery-slide { transition: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAF7F0] text-slate-900 antialiased">
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-xl">
        <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="Galeri Sekolah, beranda">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl school-olive-bg text-sm font-black tracking-wide text-white shadow-md">GS</span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-extrabold tracking-[0.08em] text-slate-900">GALERI SEKOLAH</span>
                    <span class="mt-0.5 block truncate text-xs font-medium text-slate-500">SMKN 1 Krangkeng</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="rounded-full px-4 py-2.5 text-sm font-semibold school-accent-text transition hover:bg-[#F3E6DE]">Beranda</a>
                @if (config('events.enabled'))
                    <a href="{{ route('public.gallery.index') }}" class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">Galeri</a>
                @endif
                <a href="#kegiatan" class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">Kegiatan</a>
                <a href="#tentang" class="rounded-full px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950">Tentang</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="ml-2 rounded-full school-accent-bg px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#873F2D]">Dashboard</a>
                @else
                    <a href="{{ url('/login') }}" class="ml-2 rounded-full school-accent-bg px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#873F2D]">Masuk</a>
                @endauth
            </nav>

            <details class="relative md:hidden">
                <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm" aria-label="Buka menu">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </summary>
                <nav class="absolute right-0 top-14 flex w-56 flex-col gap-1 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl" aria-label="Navigasi mobile">
                    <a href="{{ route('home') }}" class="rounded-xl px-4 py-3 text-sm font-semibold school-accent-text hover:bg-[#F3E6DE]">Beranda</a>
                    @if (config('events.enabled'))
                        <a href="{{ route('public.gallery.index') }}" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Galeri</a>
                    @endif
                    <a href="#kegiatan" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kegiatan</a>
                    <a href="#tentang" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tentang</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl school-accent-bg px-4 py-3 text-sm font-bold text-white">Dashboard</a>
                    @else
                        <a href="{{ url('/login') }}" class="rounded-xl school-accent-bg px-4 py-3 text-sm font-bold text-white">Masuk</a>
                    @endauth
                </nav>
            </details>
        </div>
    </header>

    <main>
        <section class="relative overflow-hidden school-page-bg">
            <div class="pointer-events-none absolute -right-40 -top-44 h-[32rem] w-[32rem] rounded-full school-glow-clay blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-48 -left-40 h-[28rem] w-[28rem] rounded-full school-glow-sage blur-3xl"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-[0.9fr_1.1fr] lg:gap-14 lg:px-8 lg:py-20">
                <div class="max-w-xl">
                    <span class="inline-flex items-center gap-2 rounded-full border school-accent-border-soft bg-white/90 px-3.5 py-2 text-[11px] font-extrabold uppercase tracking-[0.16em] school-accent-text shadow-sm">
                        <span class="h-2 w-2 rounded-full school-accent-bg"></span>
                        Dokumentasi resmi sekolah
                    </span>

                    <h1 class="mt-6 text-[2.65rem] font-black leading-[1.02] tracking-[-0.045em] text-slate-950 sm:text-6xl lg:text-[4.15rem]">
                        <span class="block">Setiap Momen,</span>
                        <span class="mt-1 block school-accent-text">Punya Cerita.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-base leading-8 text-slate-600 sm:text-lg">
                        Mengabadikan perjalanan, kegiatan, prestasi, dan kenangan warga sekolah dalam satu ruang dokumentasi.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @if (config('events.enabled'))
                            <a href="{{ route('public.gallery.index') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full school-accent-bg px-6 py-3 text-sm font-bold text-white shadow-lg school-accent-shadow transition hover:-translate-y-0.5 hover:bg-[#873F2D]">
                                Jelajahi Galeri
                                <span aria-hidden="true">→</span>
                            </a>
                        @else
                            <a href="#kegiatan" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full school-accent-bg px-6 py-3 text-sm font-bold text-white shadow-lg school-accent-shadow transition hover:-translate-y-0.5 hover:bg-[#873F2D]">
                                Jelajahi Kegiatan
                                <span aria-hidden="true">→</span>
                            </a>
                        @endif
                        <a href="#tentang" class="inline-flex min-h-12 items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:border-[#D9C7B0] hover:bg-[#F3E6DE] hover:text-[#873F2D]">
                            Tentang Kami
                        </a>
                    </div>

                    <div class="mt-9 flex items-center gap-3 text-sm text-slate-500">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl school-olive-soft school-accent-text">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 17.5h7M17.5 14v7"/></svg>
                        </span>
                        <span>Kenangan sekolah, tersimpan dalam satu galeri.</span>
                    </div>
                </div>

                <div class="min-w-0">
                    @if ($featuredAlbums->isNotEmpty())
                        <div class="relative">
                            <div id="album-carousel" class="relative h-[330px] overflow-hidden rounded-[1.75rem] bg-slate-200 shadow-2xl shadow-slate-900/15 sm:h-[420px] lg:h-[470px]" aria-roledescription="carousel" aria-label="Album pilihan sekolah">
                                @foreach ($featuredAlbums as $index => $album)
                                    @php
                                        $cover = $album->media->first();
                                    @endphp
                                    <article class="gallery-slide {{ $index === 0 ? 'is-active' : '' }}" data-gallery-slide="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                                        <a href="{{ route('public.gallery.album', [$album->event, $album]) }}" class="group absolute inset-0 block" tabindex="{{ $index === 0 ? '0' : '-1' }}">
                                            <img
                                                src="{{ route('public.gallery.media.file', [$album->event, $album, $cover, 'thumbnail']) }}"
                                                alt="{{ $cover?->caption ?: ($cover?->title ?: 'Dokumentasi '.$album->title) }}"
                                                class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.025]"
                                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                                @if ($index === 0) fetchpriority="high" @endif
                                            >
                                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/15 to-slate-950/5"></div>

                                            <div class="absolute inset-x-5 top-5 flex items-center justify-between gap-3 sm:inset-x-7 sm:top-7">
                                                <span class="rounded-full border border-white/25 bg-slate-950/35 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.16em] text-white backdrop-blur-md">Album pilihan</span>
                                                <span class="rounded-full bg-white/90 px-3 py-1.5 text-xs font-bold text-slate-800 shadow-sm">{{ sprintf('%02d', $index + 1) }} / {{ sprintf('%02d', $featuredAlbums->count()) }}</span>
                                            </div>

                                            <div class="absolute inset-x-5 bottom-6 text-left text-white sm:inset-x-7 sm:bottom-8">
                                                <p class="text-xs font-semibold text-[#F0D8C4]">{{ $album->event->title }}</p>
                                                <h2 class="mt-2 max-w-[18ch] text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">{{ $album->title }}</h2>
                                                <p class="mt-2 text-sm text-white/75">{{ $album->created_at?->translatedFormat('d F Y') }}</p>
                                                <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-white">
                                                    Lihat album <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span>
                                                </span>
                                            </div>
                                        </a>
                                    </article>
                                @endforeach

                                @if ($featuredAlbums->count() > 1)
                                    <div class="absolute bottom-5 right-5 z-10 flex gap-2 sm:bottom-7 sm:right-7">
                                        <button type="button" id="album-prev" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/30 bg-slate-950/45 text-white backdrop-blur transition hover:bg-slate-950/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Album sebelumnya">
                                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                        </button>
                                        <button type="button" id="album-next" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/30 bg-slate-950/45 text-white backdrop-blur transition hover:bg-slate-950/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Album berikutnya">
                                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                        </button>
                                    </div>
                                @endif
                            </div>

                            @if ($featuredAlbums->count() > 1)
                                <div id="album-dots" class="mt-5 flex items-center justify-center gap-2" aria-label="Pilih album">
                                    @foreach ($featuredAlbums as $index => $album)
                                        <button type="button" class="gallery-dot h-2.5 w-2.5 rounded-full bg-slate-300 transition-all duration-300 hover:bg-[#A65338] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#A65338] focus-visible:ring-offset-2" data-gallery-dot="{{ $index }}" aria-label="Tampilkan album {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="flex h-[330px] flex-col items-center justify-center rounded-[1.75rem] border border-dashed school-accent-border-soft bg-white px-6 text-center shadow-xl shadow-stone-900/5 sm:h-[420px] lg:h-[470px]">
                            <span class="flex h-16 w-16 items-center justify-center rounded-2xl school-accent-soft school-accent-text">
                                <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                            </span>
                            <h2 class="mt-5 text-xl font-bold text-slate-900">Album pilihan segera hadir</h2>
                            <p class="mt-2 max-w-sm text-sm leading-6 text-slate-500">Dokumentasi yang sudah disetujui dan dipublikasikan akan tampil di bagian ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section id="kegiatan" class="scroll-mt-24 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] school-accent-text">Cerita dari sekolah</p>
                        <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Kegiatan Terbaru</h2>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">Lihat kembali kegiatan dan momen yang telah dibagikan oleh sekolah.</p>
                    </div>
                    @if (config('events.enabled'))
                        <a href="{{ route('public.gallery.index') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-[#D9C7B0] hover:bg-[#F3E6DE] hover:text-[#A65338]">Semua galeri <span aria-hidden="true">→</span></a>
                    @endif
                </div>

                <div class="mt-9 grid min-w-0 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($recentEvents as $event)
                        @php
                            $coverAlbum = $event->albums->first(fn ($album) => $album->media->isNotEmpty());
                            $coverMedia = $coverAlbum?->media->first();
                        @endphp
                        <article class="group flex min-w-0 flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-900/10">
                            <a href="{{ route('public.gallery.event', $event) }}" class="relative block aspect-[16/10] overflow-hidden bg-gradient-to-br from-[#E9E4D8] to-slate-200">
                                @if ($coverMedia && $coverAlbum)
                                    <img src="{{ route('public.gallery.media.file', [$event, $coverAlbum, $coverMedia, 'thumbnail']) }}"
                                         alt="{{ $coverMedia->caption ?: ($coverMedia->title ?: 'Dokumentasi '.$event->title) }}"
                                         class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                         loading="lazy">
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#E9E4D8] via-[#E8EADF] to-slate-200"></div>
                                    <span class="absolute bottom-4 left-5 text-7xl font-black tracking-tighter text-[#586448]/10">GS</span>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></div>
                                <div class="absolute inset-x-5 bottom-5">
                                    <p class="text-xs font-semibold text-[#F1E6D2]">{{ $event->starts_at?->translatedFormat('d F Y') ?? 'Dokumentasi sekolah' }}</p>
                                    <h3 class="mt-1 line-clamp-2 text-xl font-extrabold leading-tight text-white">{{ $event->title }}</h3>
                                </div>
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                <p class="line-clamp-2 text-sm leading-6 text-slate-600">{{ $event->description ?: 'Dokumentasi kegiatan warga sekolah.' }}</p>
                                <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4 text-xs font-medium text-slate-500">
                                    <span>{{ $event->albums->count() }} album</span>
                                    <span>{{ number_format($event->albums->sum('public_media_count'), 0, ',', '.') }} dokumentasi</span>
                                </div>
                                <a href="{{ route('public.gallery.event', $event) }}" class="mt-4 inline-flex items-center justify-between rounded-xl bg-slate-100 px-4 py-3 text-sm font-bold text-slate-800 transition hover:bg-[#A65338] hover:text-white">
                                    Lihat kegiatan <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl school-accent-soft text-2xl school-accent-text">◎</span>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Belum ada kegiatan publik</h3>
                            <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-500">Kegiatan akan tampil setelah diatur menjadi publik dan memiliki dokumentasi yang sudah disetujui serta dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="tentang" class="scroll-mt-24 border-y border-slate-200 bg-white py-16 sm:py-20">
            <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 sm:px-6 lg:grid-cols-[0.7fr_1.3fr] lg:px-8">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] school-accent-text">Tentang kami</p>
                    <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Menyimpan cerita, merawat kenangan.</h2>
                </div>
                <div class="max-w-3xl text-sm leading-7 text-slate-600 sm:text-base">
                    <p>Galeri Sekolah SMKN 1 Krangkeng adalah ruang dokumentasi digital untuk mengabadikan perjalanan, kegiatan, prestasi, dan karya warga sekolah.</p>
                    <p class="mt-4">Melalui galeri ini, dokumentasi yang telah ditinjau dan dipublikasikan dapat dinikmati oleh siswa, orang tua, alumni, dan masyarakat.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 py-9 text-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 text-center sm:flex-row sm:px-6 sm:text-left lg:px-8">
            <div>
                <p class="text-sm font-bold">Galeri Sekolah · SMKN 1 Krangkeng</p>
                <p class="mt-1 text-xs text-slate-400">Dokumentasi kegiatan dan karya warga sekolah</p>
            </div>
            <p class="text-xs text-slate-500">© {{ date('Y') }} SMKN 1 Krangkeng</p>
        </div>
    </footer>

    <script>
    (() => {
        'use strict';

        const carousel = document.getElementById('album-carousel');
        if (!carousel) return;

        const slides = Array.from(carousel.querySelectorAll('[data-gallery-slide]'));
        const dots = Array.from(document.querySelectorAll('[data-gallery-dot]'));
        const previous = document.getElementById('album-prev');
        const next = document.getElementById('album-next');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (slides.length < 2) return;

        let activeIndex = 0;
        let timer = null;
        let isPaused = false;
        const intervalMs = 6500;

        const showSlide = (requestedIndex) => {
            activeIndex = (requestedIndex + slides.length) % slides.length;

            slides.forEach((slide, index) => {
                const active = index === activeIndex;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');

                const link = slide.querySelector('a');
                if (link) link.tabIndex = active ? 0 : -1;
            });

            dots.forEach((dot, index) => {
                dot.setAttribute('aria-current', index === activeIndex ? 'true' : 'false');
            });
        };

        const stopAutoplay = () => {
            if (timer !== null) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        const startAutoplay = () => {
            stopAutoplay();
            if (reducedMotion || isPaused || document.hidden) return;
            timer = window.setInterval(() => showSlide(activeIndex + 1), intervalMs);
        };

        previous?.addEventListener('click', () => {
            showSlide(activeIndex - 1);
            startAutoplay();
        });

        next?.addEventListener('click', () => {
            showSlide(activeIndex + 1);
            startAutoplay();
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const index = Number.parseInt(dot.dataset.galleryDot || '', 10);
                if (Number.isInteger(index)) showSlide(index);
                startAutoplay();
            });
        });

        carousel.addEventListener('mouseenter', () => {
            isPaused = true;
            stopAutoplay();
        });

        carousel.addEventListener('mouseleave', () => {
            isPaused = false;
            startAutoplay();
        });

        carousel.addEventListener('focusin', stopAutoplay);
        carousel.addEventListener('focusout', (event) => {
            if (!carousel.contains(event.relatedTarget)) startAutoplay();
        });

        document.addEventListener('visibilitychange', startAutoplay);
        showSlide(0);
        startAutoplay();
    })();
    </script>
</body>
</html>
