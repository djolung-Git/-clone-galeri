<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="description" content="Jelajahi dokumentasi kegiatan, karya, dan perjalanan SMKN 1 Krangkeng.">
    <meta name="theme-color" content="#F7F6F0">
    <title>Galeri Sekolah SMKN 1 Krangkeng</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --school-green: #1F5C3D;
            --school-green-deep: #0D2B1D;
            --school-green-soft: #E7F4ED;
            --school-gold: #C99A1B;
            --school-cream: #F7F6F0;
            --ink: #202821;
            --muted: #737A73;
            --line: #E5E5DC;
        }
        html { scroll-behavior: smooth; }
        body {
            background: var(--school-cream);
            color: var(--ink);
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .landing-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            color: var(--school-green);
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .16em;
            line-height: 1.4;
            text-transform: uppercase;
        }
        .landing-eyebrow::before {
            content: "";
            width: 1.5rem;
            height: 2px;
            background: var(--school-gold);
        }
        .landing-cover img { transition: transform .7s cubic-bezier(.2, .75, .25, 1); }
        .landing-cover:hover img { transform: scale(1.035); }
        .landing-event-card {
            transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease;
        }
        .landing-event-card:hover {
            transform: translateY(-3px);
            border-color: rgba(31, 92, 61, .28);
            box-shadow: 0 18px 38px rgba(13, 43, 29, .08);
        }
        .nav-link { position: relative; }
        .nav-link::after {
            content: "";
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: .3rem;
            height: 2px;
            background: var(--school-gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .25s ease;
        }
        .nav-link:hover::after,
        .nav-link[aria-current="page"]::after { transform: scaleX(1); }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .landing-cover img, .landing-event-card, .nav-link::after { transition: none !important; }
            .landing-event-card:hover { transform: none; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    @include('components.public-navbar')

    @php
        $leadAlbum = $featuredAlbums->first(fn ($album) => $album->media->isNotEmpty());
        $leadMedia = $leadAlbum?->media->first();
        $visibleEventCount = $recentEvents->count();
        $visibleMediaCount = $recentEvents->sum(
            fn ($event) => $event->albums->sum('public_media_count')
        );
    @endphp

    <main>
        <section class="overflow-hidden border-b border-[#E5E5DC] bg-[#F7F6F0]">
            <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 pb-12 pt-10 sm:px-6 sm:pb-16 sm:pt-14 lg:grid-cols-[.92fr_1.08fr] lg:gap-16 lg:px-8 lg:pb-20 lg:pt-16">
                <div class="max-w-2xl">
                    <p class="landing-eyebrow">Dokumentasi resmi SMKN 1 Krangkeng</p>
                    <h1 class="mt-6 max-w-xl text-[2.65rem] font-semibold leading-[1.08] tracking-[-.055em] text-[#202821] sm:text-5xl lg:text-[3.75rem]">
                        Satu sekolah,
                        <span class="block text-[#1F5C3D]">banyak cerita.</span>
                    </h1>
                    <p class="mt-6 max-w-lg text-base leading-7 text-[#69736B] sm:text-lg sm:leading-8">
                        Ruang untuk melihat kembali kegiatan, karya, dan perjalanan warga SMKN 1 Krangkeng melalui dokumentasi foto dan video.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#kegiatan" class="inline-flex min-h-12 items-center justify-center gap-3 rounded-full bg-[#1F5C3D] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0D2B1D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C99A1B] focus-visible:ring-offset-2">
                            Jelajahi kegiatan <span aria-hidden="true" class="text-lg leading-none">↗</span>
                        </a>
                        @if (config('events.enabled'))
                            <a href="{{ route('public.gallery.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#D8DDD5] px-6 py-3 text-sm font-semibold text-[#315541] transition hover:border-[#1F5C3D] hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C99A1B] focus-visible:ring-offset-2">
                                Buka seluruh galeri
                            </a>
                        @endif
                    </div>
                    <div class="mt-12 flex flex-wrap gap-x-10 gap-y-6 border-t border-[#E1E2D9] pt-7">
                        <div>
                            <p class="text-3xl font-semibold tracking-tight text-[#1F5C3D] tabular-nums">{{ number_format($visibleEventCount, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs font-medium text-[#737A73]">Kegiatan ditampilkan</p>
                        </div>
                        <div class="h-12 w-px bg-[#E1E2D9]"></div>
                        <div>
                            <p class="text-3xl font-semibold tracking-tight text-[#1F5C3D] tabular-nums">{{ number_format($visibleMediaCount, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs font-medium text-[#737A73]">Dokumentasi kegiatan</p>
                        </div>
                    </div>
                </div>

                <div class="relative min-w-0">
                    <div class="landing-cover relative overflow-hidden rounded-[1.35rem] bg-[#E7F4ED] shadow-[0_22px_55px_rgba(25,55,36,.12)]">
                        <div class="aspect-[5/4] sm:aspect-[1.18/1] lg:aspect-[1.1/1]">
                            @if ($leadAlbum && $leadMedia)
                                <img src="{{ route('public.gallery.media.file', [$leadAlbum->event, $leadAlbum, $leadMedia, 'thumbnail']) }}"
                                     alt="{{ $leadMedia->caption ?: ($leadMedia->title ?: 'Dokumentasi kegiatan SMKN 1 Krangkeng') }}"
                                     fetchpriority="high" decoding="async" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0D2B1D]/80 via-[#0D2B1D]/10 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-7">
                                    <p class="text-[10px] font-bold uppercase tracking-[.19em] text-[#F4D77A]">Dokumentasi terbaru</p>
                                    <h2 class="mt-2 max-w-xl text-xl font-semibold leading-snug tracking-tight sm:text-2xl">{{ $leadAlbum->title }}</h2>
                                    <p class="mt-1.5 text-sm text-white/75">{{ $leadAlbum->event->title }}</p>
                                </div>
                                <div class="absolute right-5 top-5 rounded-full border border-white/35 bg-[#0D2B1D]/30 px-3 py-1.5 text-[10px] font-semibold tracking-wide text-white backdrop-blur-sm">SMKN 1 Krangkeng</div>
                            @else
                                <div class="flex h-full flex-col items-center justify-center px-8 text-center">
                                    <img src="{{ asset('images/crest-smkn1-krangkeng.webp') }}" alt="Lambang SMKN 1 Krangkeng" class="h-24 w-24 object-contain">
                                    <p class="mt-5 text-sm font-semibold text-[#1F5C3D]">Dokumentasi sekolah</p>
                                    <p class="mt-1 max-w-xs text-xs leading-5 text-[#737A73]">Foto kegiatan akan tampil di sini setelah dipublikasikan.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -left-3 -z-10 h-24 w-24 rounded-full border border-[#C99A1B]/35 sm:-left-5 sm:h-32 sm:w-32"></div>
                </div>
            </div>
        </section>

        <section id="kegiatan" class="scroll-mt-24 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-5">
                    <div>
                        <p class="landing-eyebrow">Arsip sekolah</p>
                        <h2 class="mt-3 text-3xl font-semibold tracking-[-.045em] text-[#202821] sm:text-4xl">Jelajahi kegiatan</h2>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-[#737A73] sm:text-base">Cerita dan dokumentasi kegiatan yang telah dipublikasikan oleh sekolah.</p>
                    </div>
                    @if (config('events.enabled'))
                        <a href="{{ route('public.gallery.index') }}" class="inline-flex items-center gap-2 pb-1 text-sm font-semibold text-[#1F5C3D] transition hover:text-[#0D2B1D]">
                            Lihat semua kegiatan <span aria-hidden="true" class="text-lg">↗</span>
                        </a>
                    @endif
                </div>

                <div class="mt-9 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($recentEvents as $event)
                        @php
                            $coverAlbum = $event->albums->first(fn ($album) => $album->media->isNotEmpty());
                            $coverMedia = $coverAlbum?->media->first();
                        @endphp
                        <article class="landing-event-card group min-w-0 overflow-hidden rounded-[1.2rem] border border-[#E5E5DC] bg-white">
                            <a href="{{ route('public.gallery.event', $event) }}" class="block">
                                <div class="landing-cover relative aspect-[16/10] overflow-hidden bg-[#E7F4ED]">
                                    @if ($coverMedia)
                                        <img src="{{ route('public.gallery.media.file', [$event, $coverAlbum, $coverMedia, 'thumbnail']) }}"
                                             alt="{{ $coverMedia->caption ?: ($coverMedia->title ?: 'Dokumentasi '.$event->title) }}"
                                             loading="lazy" decoding="async" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full items-center justify-center">
                                            <img src="{{ asset('images/crest-smkn1-krangkeng.webp') }}" alt="" class="h-16 w-16 object-contain opacity-65">
                                        </div>
                                    @endif
                                    <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                                        <span class="rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-[#1F5C3D]">Publik</span>
                                        <span class="rounded-full bg-[#0D2B1D]/75 px-3 py-1.5 text-[10px] font-semibold text-white backdrop-blur-sm">{{ $event->status === 'open' ? 'Sedang dibuka' : 'Arsip kegiatan' }}</span>
                                    </div>
                                </div>
                                <div class="p-5 sm:p-6">
                                    <p class="text-xs font-semibold text-[#8A7A4F]">{{ $event->starts_at?->format('d M Y') ?? 'Dokumentasi sekolah' }}</p>
                                    <h3 class="mt-2 line-clamp-2 text-xl font-semibold leading-snug tracking-[-.025em] text-[#202821] transition group-hover:text-[#1F5C3D]">{{ $event->title }}</h3>
                                    <p class="mt-3 line-clamp-2 min-h-12 text-sm leading-6 text-[#737A73]">{{ $event->description ?: 'Dokumentasi kegiatan SMKN 1 Krangkeng.' }}</p>
                                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-[#ECEDE7] pt-4 text-xs text-[#737A73]">
                                        <span>{{ $event->albums->count() }} album</span>
                                        <span>{{ number_format($event->albums->sum('public_media_count'), 0, ',', '.') }} dokumentasi</span>
                                    </div>
                                    <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#1F5C3D]">
                                        Lihat dokumentasi <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span>
                                    </span>
                                </div>
                            </a>
                        </article>
                    @empty
                        <div class="col-span-full rounded-[1.2rem] border border-dashed border-[#C9D7CB] bg-white px-6 py-16 text-center">
                            <img src="{{ asset('images/crest-smkn1-krangkeng.webp') }}" alt="" class="mx-auto h-14 w-14 object-contain opacity-70">
                            <h3 class="mt-5 text-lg font-semibold text-[#202821]">Belum ada kegiatan publik</h3>
                            <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-[#737A73]">Kegiatan akan tampil di sini setelah dipublikasikan dan memiliki dokumentasi yang disetujui.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="tentang" class="scroll-mt-24 border-y border-[#244C36] bg-[#0D2B1D] py-14 text-white sm:py-16">
            <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 sm:px-6 md:grid-cols-[auto_1fr] md:gap-10 lg:px-8">
                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-white/15 bg-white/5 p-3">
                    <img src="{{ asset('images/crest-smkn1-krangkeng.webp') }}" alt="Lambang SMKN 1 Krangkeng" class="h-full w-full object-contain">
                </div>
                <div class="max-w-3xl">
                    <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#E7C76B]">Tentang galeri</p>
                    <h2 class="mt-3 text-2xl font-semibold leading-tight tracking-[-.035em] sm:text-3xl">Merawat cerita dan perjalanan sekolah.</h2>
                    <p class="mt-3 text-sm leading-7 text-white/70 sm:text-base">Galeri Sekolah SMKN 1 Krangkeng menjadi ruang dokumentasi digital untuk melihat kegiatan, karya, dan momen warga sekolah yang telah dipublikasikan.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#0D2B1D] pb-8 pt-6 text-center">
        <div class="mx-auto max-w-7xl border-t border-white/10 px-4 pt-6 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold text-white">Galeri Sekolah <span class="px-1 text-[#C99A1B]">·</span> SMKN 1 Krangkeng</p>
            <p class="mt-1 text-xs text-white/55">Dokumentasi kegiatan dan karya warga sekolah</p>
            <p class="mt-3 text-[11px] text-white/35">© {{ date('Y') }} SMKN 1 Krangkeng. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
