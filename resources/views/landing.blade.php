<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="description" content="Galeri dokumentasi resmi SMKN 1 Krangkeng. Setiap momen punya cerita.">
    <meta name="theme-color" content="#0D2B1D">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Galeri Sekolah SMKN 1 Krangkeng</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dancing-script:600,700|bebas-neue:400&display=swap" rel="stylesheet">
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

        /* Penanda aktif navbar publik bersama di semua halaman. */
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; left: 1rem; right: 1rem; bottom: .3rem; height: 2px; background: var(--smkn-gold); transform: scaleX(0); transform-origin: left; transition: transform .25s ease; }
        .nav-link:hover::after, .nav-link[aria-current="page"]::after { transform: scaleX(1); }

        /* ===== Hero "timed cards opening" ===== */
        .hero { --cw: clamp(6.5rem, 34vw, 8rem); --gap: .55rem; --card-step: calc(var(--cw) * .72); --interval: 5000ms; --ease-out: cubic-bezier(.22, 1, .36, 1); min-height: calc(100svh - 7.25rem); }
        .hero { --ch: calc(var(--cw) * 1.42); }
        @media (min-width: 640px) { .hero { --cw: clamp(6.75rem, 18vw, 8.5rem); --gap: .65rem; --card-step: calc(var(--cw) * .72); min-height: calc(100svh - 4.5rem); } }
        @media (min-width: 768px) { .hero { --cw: clamp(6rem, 10vw, 8.5rem); --gap: .65rem; --card-step: calc(var(--cw) * .72); min-height: max(620px, calc(100svh - 4.5rem)); } }
        @media (min-width: 1280px) { .hero { --cw: clamp(7rem, 9vw, 9rem); --gap: .75rem; --card-step: calc(var(--cw) * .72); min-height: max(700px, calc(100svh - 4.5rem)); } }
        .font-condensed { font-family: 'Bebas Neue', 'Oswald', 'Arial Narrow', Impact, sans-serif; }

        .hero-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity 1s ease; }
        .hero-bg.is-active { opacity: 1; }
        .hero-bg.no-fade { transition: none; }

        .hero-progress { position: absolute; left: 0; top: 0; z-index: 20; height: 3px; width: 100%; background: var(--smkn-gold); transform: scaleX(0); transform-origin: left; }
        .hero-progress.run { animation: hero-progress var(--interval) linear forwards; }
        .hero:hover .hero-progress.run, .hero:focus-within .hero-progress.run, .hero.is-paused .hero-progress.run { animation-play-state: paused; }
        @keyframes hero-progress { to { transform: scaleX(1); } }

        /* Teks: slide lama keluar cepat, slide baru masuk berurutan setelah kartu membuka. */
        .hero-info { display: grid; }
        .hero-info > .gallery-slide { grid-area: 1 / 1; visibility: hidden; pointer-events: none; transition: visibility 0s .45s; }
        .hero-info > .gallery-slide.is-active { visibility: visible; pointer-events: auto; transition: visibility 0s; }
        .hero-info > .gallery-slide > * { opacity: 0; transform: translateY(1.1rem); transition: opacity .35s ease, transform .35s ease; }
        .hero-info > .gallery-slide.is-active > * { opacity: 1; transform: none; transition: opacity .8s ease calc(.6s + var(--i, 0) * .09s), transform .9s var(--ease-out) calc(.6s + var(--i, 0) * .09s); }
        .hero-title { font-size: clamp(3rem, 6vw, 6rem); line-height: .92; letter-spacing: .012em; text-transform: uppercase; text-shadow: 0 6px 32px rgba(0, 0, 0, .45); overflow-wrap: anywhere; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 3; line-clamp: 3; overflow: hidden; }

        .hero-cards { position: relative; height: var(--ch); }

        /* Compact album deck anchored to the hero's lower-right corner. */
        .hero-album-stage { position: relative; display: flex; width: 100%; flex-direction: column; align-items: flex-end; align-self: end; justify-self: end; margin-top: auto; transform: translate(0, 1.25rem); }
        @media (min-width: 768px) { .hero-album-stage { transform: translate(1rem, 2rem); } }
        @media (min-width: 1280px) { .hero-album-stage { transform: translate(1.5rem, 2.5rem); } }
        .hero-card { position: absolute; top: 0; right: 0; left: auto; width: var(--cw); height: var(--ch); padding: 0; border: 1px solid rgba(255, 255, 255, .22); border-radius: 1.25rem; overflow: hidden; cursor: pointer; text-align: left; color: #fff; background: var(--smkn-kretek-deep); box-shadow: 0 20px 44px -16px rgba(0, 0, 0, .65); transform: translate3d(calc(var(--slot) * var(--card-step) * -1), 0, 0); will-change: transform; transition: transform 1s var(--ease-out) calc((var(--slot) + 1) * 55ms), opacity .45s ease, border-color .25s ease; }
        .hero-card:hover { border-color: var(--smkn-gold); }
        .hero-card:focus-visible { outline: 2px solid var(--smkn-gold); outline-offset: 3px; }
        .hero-card.is-current { opacity: 0; pointer-events: none; }
        .hero-card.teleport { transition: none; }
        .hero-card img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .7s ease; }
        .hero-card:hover img { transform: scale(1.06); }

        .hero-opener { position: absolute; z-index: 1; overflow: hidden; background-size: cover; background-position: center; pointer-events: none; will-change: left, top, width, height; }
        .hero-opener::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to right, rgba(13, 43, 29, .9), rgba(13, 43, 29, .45) 50%, transparent), linear-gradient(to top, rgba(13, 43, 29, .9), transparent 55%, rgba(13, 43, 29, .35)); }

        .hero-btn { display: inline-flex; height: 2.75rem; width: 2.75rem; align-items: center; justify-content: center; border-radius: 9999px; border: 1px solid rgba(255, 255, 255, .3); background: rgba(255, 255, 255, .08); color: #fff; backdrop-filter: blur(6px); transition: background-color .2s ease, color .2s ease, border-color .2s ease; }
        .hero-btn:hover { background: var(--smkn-gold); border-color: var(--smkn-gold); color: var(--smkn-kretek-deep); }
        .hero-btn:focus-visible { outline: 2px solid var(--smkn-gold); outline-offset: 3px; }

        .dot-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgba(244, 200, 74, .22) 1px, transparent 0);
            background-size: 26px 26px;
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .hero-bg, .hero-card, .hero-card img, .hero-info > .gallery-slide, .hero-info > .gallery-slide > *, .nav-link::after { transition: none !important; }
            .hero-progress { display: none; }
        }
    </style>
</head>
<body class="min-h-screen text-slate-900 antialiased">
    @include('components.public-navbar')

    <main>
        <!-- Hero: timed cards opening -->
        <section id="hero" class="hero relative isolate flex overflow-hidden bg-[color:var(--smkn-kretek-deep)] text-white" data-count="{{ count($featuredAlbums) }}" aria-label="Album pilihan">
            <div class="absolute inset-0 -z-10">
                @forelse ($featuredAlbums as $index => $album)
                    <img src="{{ route('public.gallery.media.file', [$album->event, $album, $album->media->first(), 'web']) }}"
                         alt="" aria-hidden="true" decoding="async" data-hero-bg
                         class="hero-bg {{ $index === 0 ? 'is-active' : '' }}">
                @empty
                    <div class="absolute inset-0 bg-gradient-to-br from-[color:var(--smkn-kretek-deep)] via-[color:var(--smkn-kretek)] to-[color:var(--smkn-kretek-deep)]"></div>
                    <div class="dot-pattern absolute inset-0 opacity-60"></div>
                    <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-[color:var(--smkn-gold)]/15 blur-3xl"></div>
                @endforelse
                <div class="absolute inset-0 bg-gradient-to-r from-[color:var(--smkn-kretek-deep)]/90 via-[color:var(--smkn-kretek-deep)]/45 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/90 via-transparent to-[color:var(--smkn-kretek-deep)]/35"></div>
            </div>

            @if (count($featuredAlbums) > 1)
                <div id="hero-progress" class="hero-progress" aria-hidden="true"></div>
            @endif

            <h1 class="sr-only">Galeri Sekolah SMKN 1 Krangkeng. Setiap Momen, Punya Cerita.</h1>

            <div class="relative z-10 mx-auto flex w-full max-w-7xl flex-col justify-center gap-8 px-4 py-10 sm:px-6 sm:py-12 md:grid md:grid-cols-[minmax(0,.92fr)_minmax(0,1.08fr)] md:items-center md:gap-8 md:px-8 md:py-14">
                <div class="min-w-0">
                    <p class="font-script text-2xl font-bold text-[color:var(--smkn-gold)] sm:text-3xl" aria-hidden="true">Setiap Momen, Punya Cerita.</p>

                    <div class="hero-info mt-3 sm:mt-4">
                        @forelse ($featuredAlbums as $index => $album)
                            <article class="gallery-slide {{ $index === 0 ? 'is-active' : '' }}" data-index="{{ $index }}" @if ($index !== 0) aria-hidden="true" @endif>
                                <p style="--i:0" class="text-[11px] font-bold uppercase tracking-[0.22em] text-white/80 sm:text-xs">
                                    {{ $album->event->title }}<span class="mx-2 text-[color:var(--smkn-gold)]">•</span>{{ $album->created_at?->format('d M Y') }}
                                </p>
                                <h2 style="--i:1" class="hero-title font-condensed mt-3 font-normal text-white">{{ $album->title }}</h2>
                                <p style="--i:2" class="mt-4 max-w-xl text-sm leading-6 text-white/80 sm:text-base sm:leading-7">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($album->description ?: 'Dokumentasi foto dan video kegiatan SMKN 1 Krangkeng.'), 150) }}
                                </p>
                                <a href="{{ route('public.gallery.album', [$album->event, $album]) }}" style="--i:3"
                                   class="group mt-6 inline-flex items-center gap-3 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[color:var(--smkn-gold)] focus-visible:ring-offset-2 focus-visible:ring-offset-[color:var(--smkn-kretek-deep)]"
                                   @if ($index !== 0) tabindex="-1" @endif>
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[color:var(--smkn-gold)] text-[color:var(--smkn-kretek-deep)] shadow-lg shadow-black/30 transition group-hover:scale-110">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>
                                    </span>
                                    <span class="rounded-full border border-white/35 bg-white/5 px-5 py-2.5 text-xs font-bold uppercase tracking-[0.18em] text-white backdrop-blur transition group-hover:border-[color:var(--smkn-gold)] group-hover:bg-white/10">Lihat Album</span>
                                </a>
                            </article>
                        @empty
                            <article class="gallery-slide is-active">
                                <h2 style="--i:1" class="hero-title font-condensed mt-1 font-normal text-white">Galeri Sekolah<br><span class="text-[color:var(--smkn-gold)]">SMKN&nbsp;1 Krangkeng</span></h2>
                                <p style="--i:2" class="mt-4 max-w-xl text-sm leading-6 text-white/80 sm:text-base sm:leading-7">
                                    Mengabadikan setiap perjalanan, kegiatan, prestasi, dan kenangan warga sekolah. Album akan tampil di sini setelah dokumentasinya dipublikasikan.
                                </p>
                                <a href="#kegiatan" style="--i:3" class="group mt-6 inline-flex items-center gap-3 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[color:var(--smkn-gold)]">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[color:var(--smkn-gold)] text-[color:var(--smkn-kretek-deep)] shadow-lg shadow-black/30 transition group-hover:scale-110">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14"/><path d="M6 13l6 6 6-6"/></svg>
                                    </span>
                                    <span class="rounded-full border border-white/35 bg-white/5 px-5 py-2.5 text-xs font-bold uppercase tracking-[0.18em] text-white backdrop-blur">Jelajahi Galeri</span>
                                </a>
                            </article>
                        @endforelse
                    </div>
                </div>

                @if (count($featuredAlbums) > 1)
                    <div class="hero-album-stage min-w-0">
                        <div id="hero-cards" class="hero-cards" role="group" aria-label="Pilih album">
                            @foreach ($featuredAlbums as $index => $album)
                                <button type="button" data-index="{{ $index }}"
                                        class="hero-card {{ $index === 0 ? 'is-current' : '' }}"
                                        style="--slot: {{ $index - 1 }}"
                                        aria-label="Tampilkan album {{ $album->title }}">
                                    <img src="{{ route('public.gallery.media.file', [$album->event, $album, $album->media->first(), 'thumbnail']) }}" alt="" loading="lazy" draggable="false">
                                    <span class="absolute inset-0 bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/95 via-[color:var(--smkn-kretek-deep)]/25 to-transparent"></span>
                                    <span class="absolute inset-x-4 bottom-4">
                                        <span class="block truncate text-[10px] font-semibold uppercase tracking-[0.14em] text-[color:var(--smkn-gold)] sm:text-[11px]">{{ $album->event->title }}</span>
                                        <span class="font-condensed mt-1 line-clamp-3 block text-xl leading-[1.02] tracking-wide text-white sm:text-2xl lg:text-[1.7rem]">{{ $album->title }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        <div class="mt-4 flex w-full items-center justify-end gap-4">
                            <div class="flex gap-2">
                                <button type="button" id="prev-btn" class="hero-btn" aria-label="Album sebelumnya">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                                </button>
                                <button type="button" id="next-btn" class="hero-btn" aria-label="Album berikutnya">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                                </button>
                            </div>
                            <p class="font-condensed flex items-baseline gap-1 text-5xl leading-none tracking-wider text-white/90 sm:text-6xl" aria-hidden="true">
                                <span id="hero-current">01</span><span class="text-xl text-white/40 sm:text-2xl">/{{ sprintf('%02d', count($featuredAlbums)) }}</span>
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Kegiatan Terbaru -->
        <section id="kegiatan" class="scroll-mt-20 py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="flex items-center gap-3 text-[11px] font-extrabold uppercase tracking-[0.22em] text-[color:var(--smkn-kretek)]">
                            <span class="h-0.5 w-8 rounded bg-[color:var(--smkn-gold)]"></span>
                            Arsip sekolah
                        </p>
                        <h2 class="font-display mt-3 text-3xl font-black text-[color:var(--smkn-kretek-deep)] sm:text-4xl">Kegiatan Terbaru</h2>
                        <p class="mt-2 text-sm text-slate-500 sm:text-base">Dokumentasi kegiatan yang telah dipublikasikan.</p>
                    </div>
                    <span class="rounded-full border border-[color:var(--smkn-gold)]/60 bg-[color:var(--smkn-gold)]/15 px-4 py-2 text-xs font-bold text-[color:var(--smkn-kretek-deep)]">{{ count($recentEvents) }} kegiatan</span>
                </div>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @forelse ($recentEvents as $event)
                        @php
                            $coverAlbum = $event->albums->first(fn ($album) => $album->media->isNotEmpty());
                            $coverMedia = $coverAlbum?->media->first();
                        @endphp
                        <article class="group flex min-w-0 flex-col overflow-hidden rounded-[1.75rem] border border-[color:var(--smkn-kretek)]/10 bg-white shadow-sm shadow-[color:var(--smkn-kretek-deep)]/5 transition duration-300 hover:-translate-y-1.5 hover:border-[color:var(--smkn-gold)]/70 hover:shadow-xl hover:shadow-[color:var(--smkn-kretek-deep)]/15">
                            <a href="{{ route('public.gallery.event', $event) }}" class="relative block aspect-[16/10] overflow-hidden bg-[color:var(--smkn-kretek-soft)]">
                                @if ($coverMedia)
                                    <img src="{{ route('public.gallery.media.file', [$event, $coverAlbum, $coverMedia, 'thumbnail']) }}"
                                         alt="{{ $coverMedia->caption ?: ($coverMedia->title ?: 'Dokumentasi '.$event->title) }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                @else
                                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,_rgba(244,200,74,.35),_transparent_35%),linear-gradient(135deg,#E7F4ED,#bfe3cf)]"></div>
                                    <span class="absolute bottom-3 left-5 text-7xl font-black tracking-tighter text-[color:var(--smkn-kretek)]/15">GS</span>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/85 via-[color:var(--smkn-kretek-deep)]/10 to-transparent"></div>
                                <div class="absolute inset-x-4 top-4 flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-[color:var(--smkn-gold)] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[color:var(--smkn-kretek-deep)] shadow-sm">Publik</span>
                                    <span class="rounded-full bg-[color:var(--smkn-kretek-deep)]/55 px-3 py-1.5 text-[10px] font-semibold text-white backdrop-blur">{{ $event->status === 'open' ? 'Sedang dibuka' : 'Arsip kegiatan' }}</span>
                                </div>
                                <div class="absolute inset-x-5 bottom-5">
                                    <p class="text-xs font-semibold text-[color:var(--smkn-gold)]">{{ $event->starts_at?->format('d M Y') ?? 'Dokumentasi sekolah' }}</p>
                                    <h3 class="mt-1 line-clamp-2 text-xl font-extrabold leading-tight tracking-tight text-white">{{ $event->title }}</h3>
                                </div>
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                <p class="line-clamp-2 min-h-12 text-sm leading-6 text-slate-600">
                                    {{ $event->description ?: 'Dokumentasi kegiatan SMKN 1 Krangkeng.' }}
                                </p>
                                <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4 text-xs font-medium text-slate-500">
                                    <span>{{ $event->albums->count() }} album</span>
                                    <span>{{ number_format($event->albums->sum('public_media_count'), 0, ',', '.') }} dokumentasi</span>
                                </div>
                                <a href="{{ route('public.gallery.event', $event) }}" class="mt-4 inline-flex items-center justify-between rounded-xl bg-[color:var(--smkn-kretek)] px-4 py-3 text-sm font-bold text-white transition hover:bg-[color:var(--smkn-kretek-deep)]">
                                    Lihat kegiatan
                                    <span aria-hidden="true" class="text-lg leading-none text-[color:var(--smkn-gold)] transition group-hover:translate-x-1">→</span>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-[1.75rem] border border-dashed border-[color:var(--smkn-kretek)]/30 bg-white px-6 py-16 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[color:var(--smkn-kretek-soft)] text-2xl text-[color:var(--smkn-kretek)]">◎</div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Belum ada kegiatan publik</h3>
                            <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-500">
                                Kegiatan akan tampil di sini setelah diatur menjadi Publik dan memiliki foto atau video yang telah disetujui serta dipublikasikan.
                            </p>
                        </div>
                    @endforelse
                </div>

                @if (config('events.enabled'))
                    <div class="mt-10 text-center">
                        <a href="{{ route('public.gallery.index') }}" class="inline-flex items-center gap-2 rounded-full border-2 border-[color:var(--smkn-kretek)] px-7 py-3 text-sm font-bold text-[color:var(--smkn-kretek)] transition hover:bg-[color:var(--smkn-kretek)] hover:text-white">
                            Lihat semua kegiatan <span aria-hidden="true">→</span>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Tentang Galeri -->
        <section id="tentang" class="relative isolate scroll-mt-20 overflow-hidden bg-[color:var(--smkn-kretek-deep)] py-16 text-white sm:py-24">
            <div class="dot-pattern absolute inset-0 -z-10 opacity-50"></div>
            <div class="absolute -bottom-32 -left-24 -z-10 h-96 w-96 rounded-full bg-[color:var(--smkn-gold)]/10 blur-3xl"></div>
            <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
                <span class="inline-flex items-center gap-2 rounded-full border border-[color:var(--smkn-gold)]/40 bg-[color:var(--smkn-gold)]/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[color:var(--smkn-gold)]">
                    Tentang Galeri
                </span>
                <h2 class="font-script mt-6 text-5xl font-bold leading-[1.15] sm:text-6xl lg:text-7xl">Setiap Momen,<br> Punya <span class="text-[color:var(--smkn-gold)]">Cerita.</span></h2>
                <div class="mx-auto mt-6 h-1 w-16 rounded-full bg-[color:var(--smkn-gold)]"></div>
                <p class="mt-8 text-base leading-8 text-emerald-50/85">
                    Galeri Sekolah SMKN 1 Krangkeng adalah ruang dokumentasi digital yang mengabadikan setiap perjalanan, kegiatan, prestasi, dan kenangan warga sekolah. Semua dokumentasi diproses, ditinjau, dan dipublikasikan dengan standar kualitas tinggi agar dapat dinikmati oleh publik secara luas.
                </p>
                <p class="mt-4 text-base leading-8 text-emerald-50/70">
                    Kami percaya bahwa setiap momen berharga layak untuk diingat dan dibagikan. Melalui galeri ini, kami berkomitmen menjaga integritas dokumentasi sekolah dengan proses editorial yang ketat dan penuh tanggung jawab.
                </p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[color:var(--smkn-kretek-deep)] pb-10 pt-2 text-center">
        <div class="mx-auto max-w-7xl border-t border-[color:var(--smkn-gold)]/25 px-4 pt-8 sm:px-6 lg:px-8">
            <p class="text-sm font-bold text-white">Galeri Sekolah · <span class="text-[color:var(--smkn-gold)]">SMKN 1 Krangkeng</span></p>
            <p class="mt-1 text-xs text-white/55">Dokumentasi kegiatan dan karya warga sekolah</p>
            <p class="mt-4 text-xs text-white/35">© {{ date('Y') }} SMKN 1 Krangkeng. All rights reserved.</p>
        </div>
    </footer>

    <script>
    (function () {
        'use strict';

        const hero = document.getElementById('hero');
        const cards = Array.from(document.querySelectorAll('#hero-cards .hero-card'));
        const slides = Array.from(document.querySelectorAll('.hero-info > .gallery-slide'));
        const bgs = Array.from(document.querySelectorAll('[data-hero-bg]'));
        const progress = document.getElementById('hero-progress');
        const counter = document.getElementById('hero-current');
        const total = cards.length;
        if (!hero || total < 2) return;

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const OPEN_MS = 1050;
        const OPEN_EASE = 'cubic-bezier(.65, .05, .2, 1)';
        let active = 0;
        let busy = false;
        const slotOf = (i, a) => ((i - a + total) % total) - 1;
        const frame = () => new Promise((r) => requestAnimationFrame(() => r()));

        const restartProgress = () => {
            if (!progress || reduced) return;
            progress.classList.remove('run');
            void progress.offsetWidth;
            progress.classList.add('run');
        };

        const setSlides = () => {
            slides.forEach((el, i) => {
                const on = i === active;
                el.classList.toggle('is-active', on);
                el.setAttribute('aria-hidden', on ? 'false' : 'true');
                el.querySelectorAll('a').forEach((a) => on ? a.removeAttribute('tabindex') : a.setAttribute('tabindex', '-1'));
            });
            if (counter) counter.textContent = String(active + 1).padStart(2, '0');
        };

        // Kartu aktif langsung disembunyikan di posisinya; kartu yang sudah lewat
        // dipindah ke ujung antrean tanpa terbang melintasi layar.
        const setCards = () => {
            cards.forEach((card, i) => {
                const slot = slotOf(i, active);
                const old = parseInt(card.style.getPropertyValue('--slot'), 10);
                const jump = i === active || slot > old + 1;
                if (jump) {
                    card.classList.add('teleport');
                    if (i !== active) card.style.opacity = '0';
                    card.style.setProperty('--slot', slot);
                    card.classList.toggle('is-current', i === active);
                    void card.offsetWidth;
                    card.classList.remove('teleport');
                    card.style.opacity = '';
                } else {
                    card.style.setProperty('--slot', slot);
                    card.classList.toggle('is-current', false);
                }
            });
        };

        const showBg = (index, instant) => {
            if (instant) bgs.forEach((bg) => bg.classList.add('no-fade'));
            bgs.forEach((bg, i) => bg.classList.toggle('is-active', i === index));
            if (instant) { void hero.offsetWidth; bgs.forEach((bg) => bg.classList.remove('no-fade')); }
        };

        const inView = (rect, hr) => rect.right > hr.left + 8 && rect.left < hr.right - 8;

        const go = async (target) => {
            target = (target + total) % total;
            if (busy || target === active) return;
            busy = true;

            const card = cards[target];
            const bg = bgs[target];
            const hr = hero.getBoundingClientRect();
            const cr = card.getBoundingClientRect();
            const canOpen = !reduced && inView(cr, hr) && typeof card.animate === 'function';

            // Pastikan foto layar penuh sudah siap sebelum animasi, agar tidak ada loncatan.
            try { if (bg && bg.decode) await bg.decode(); } catch (e) { /* abaikan */ }

            active = target;
            setSlides();
            restartProgress();

            if (!canOpen) {
                showBg(active, false);
                setCards();
                setTimeout(() => { busy = false; }, 900);
                return;
            }

            const opener = document.createElement('div');
            opener.className = 'hero-opener';
            opener.style.backgroundImage = 'url("' + (bg.currentSrc || bg.src) + '")';
            const from = { left: cr.left - hr.left + 'px', top: cr.top - hr.top + 'px', width: cr.width + 'px', height: cr.height + 'px', borderRadius: '20px' };
            const to = { left: '0px', top: '0px', width: hr.width + 'px', height: hr.height + 'px', borderRadius: '0px' };
            Object.assign(opener.style, from);
            hero.appendChild(opener);
            await frame();

            setCards();

            try {
                await opener.animate([from, to], { duration: OPEN_MS, easing: OPEN_EASE, fill: 'forwards' }).finished;
                showBg(active, true);
                await frame();
                await opener.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 450, easing: 'ease', fill: 'forwards' }).finished;
            } catch (e) {
                showBg(active, true);
            } finally {
                opener.remove();
                busy = false;
            }
        };

        document.getElementById('next-btn')?.addEventListener('click', () => go(active + 1));
        document.getElementById('prev-btn')?.addEventListener('click', () => go(active - 1));
        cards.forEach((card, i) => card.addEventListener('click', () => go(i)));
        progress?.addEventListener('animationend', () => {
            const advance = () => (busy ? setTimeout(advance, 200) : go(active + 1));
            advance();
        });

        // Geser jari di hero (mobile)
        let startX = null;
        hero.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; hero.classList.add('is-paused'); }, { passive: true });
        hero.addEventListener('touchend', (e) => {
            hero.classList.remove('is-paused');
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            startX = null;
            if (Math.abs(dx) > 50) go(active + (dx < 0 ? 1 : -1));
        }, { passive: true });

        // Jeda saat tab tidak terlihat
        document.addEventListener('visibilitychange', () => hero.classList.toggle('is-paused', document.hidden));

        restartProgress();
    })();
    </script>
</body>
</html>
