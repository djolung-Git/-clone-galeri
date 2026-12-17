@extends('public-gallery.layout')

@section('page-title', 'Galeri Publik')
@section('meta-description', 'Lihat dokumentasi kegiatan dan album foto/video yang telah dipublikasikan oleh SMKN 1 Krangkeng.')

@section('content')
@php
    $featuredEvent = $events->getCollection()->first();
    $featuredAlbum = $featuredEvent?->albums->first(fn ($album) => $album->media->isNotEmpty());
    $featuredMedia = $featuredAlbum?->media->first();
    $documentedCount = $events->getCollection()->sum(fn ($event) => $event->albums->sum('public_media_count'));
@endphp

<section class="grid overflow-hidden border-y gallery-rule lg:grid-cols-[.92fr_1.08fr]">
    <div class="flex min-w-0 flex-col justify-center py-9 sm:py-12 lg:py-14 lg:pr-12">
        <p class="gallery-kicker">Arsip visual sekolah</p>
        <h1 class="font-editorial mt-6 max-w-2xl text-5xl font-semibold leading-[1.06] text-[color:var(--smkn-kretek-deep)] sm:text-6xl lg:text-[4.5rem]">
            Momen yang<br><span class="italic text-[color:var(--smkn-kretek)]">terus hidup.</span>
        </h1>
        <p class="mt-6 max-w-lg text-sm leading-7 text-stone-600 sm:text-base sm:leading-8">
            Kumpulan cerita, karya, dan perjalanan warga SMKN 1 Krangkeng. Pilih kegiatan, buka albumnya, lalu temukan kembali setiap momennya.
        </p>
        <div class="mt-8 flex flex-wrap items-center gap-4">
            <a href="#kegiatan" class="inline-flex items-center gap-3 border-b border-[color:var(--smkn-kretek)] pb-2 text-sm font-extrabold text-[color:var(--smkn-kretek)] transition hover:gap-5">
                Jelajahi arsip <span aria-hidden="true" class="text-lg text-[color:var(--smkn-gold-deep)]">↘</span>
            </a>
            <span class="text-xs font-medium text-stone-500">Terbuka untuk semua pengunjung</span>
        </div>
        <div class="mt-10 grid max-w-md grid-cols-2 border-t gallery-rule pt-5">
            <div>
                <p class="font-editorial text-3xl text-[color:var(--smkn-kretek-deep)]">{{ number_format($events->total(), 0, ',', '.') }}</p>
                <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.16em] text-stone-500">Kegiatan publik</p>
            </div>
            <div class="border-l gallery-rule pl-6">
                <p class="font-editorial text-3xl text-[color:var(--smkn-kretek-deep)]">{{ number_format($documentedCount, 0, ',', '.') }}</p>
                <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.16em] text-stone-500">Dokumentasi</p>
            </div>
        </div>
    </div>

    <div class="relative min-h-[300px] overflow-hidden bg-[#e5e8dc] sm:min-h-[390px] lg:min-h-[500px]">
        @if ($featuredMedia)
            <img src="{{ route('public.gallery.media.file', [$featuredEvent, $featuredAlbum, $featuredMedia, 'web']) }}"
                 alt="{{ $featuredMedia->caption ?: ($featuredMedia->title ?: 'Dokumentasi kegiatan sekolah') }}"
                 fetchpriority="high"
                 class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/75 via-transparent to-transparent"></div>
            <div class="absolute left-5 top-5 flex items-center gap-2 bg-[color:var(--smkn-cream)] px-3 py-2 text-[10px] font-extrabold uppercase tracking-[0.16em] text-[color:var(--smkn-kretek-deep)] sm:left-7 sm:top-7">
                <span class="h-1.5 w-1.5 rounded-full bg-[color:var(--smkn-gold-deep)]"></span>
                Pilihan dokumentasi
            </div>
            <div class="absolute inset-x-5 bottom-5 text-white sm:inset-x-8 sm:bottom-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[color:var(--smkn-gold)]">{{ $featuredEvent->starts_at?->format('d M Y') ?? 'Kegiatan sekolah' }}</p>
                <p class="mt-2 max-w-xl font-editorial text-2xl font-semibold leading-tight sm:text-3xl">{{ $featuredEvent->title }}</p>
            </div>
        @else
            <div class="absolute inset-0 bg-[linear-gradient(145deg,#e6ebdf,#cbd9cb)]"></div>
            <div class="absolute inset-8 border border-[color:var(--smkn-kretek)]/20 sm:inset-12"></div>
            <div class="absolute bottom-8 left-8 font-editorial text-8xl italic text-[color:var(--smkn-kretek)]/20 sm:bottom-12 sm:left-12 sm:text-9xl">01</div>
            <div class="absolute right-8 top-8 text-right text-[10px] font-bold uppercase tracking-[0.2em] text-[color:var(--smkn-kretek)]/60 sm:right-12 sm:top-12">SMKN 1<br>Krangkeng</div>
        @endif
    </div>
</section>

<section id="kegiatan" class="scroll-mt-28">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4 border-b gallery-rule pb-5">
        <div>
            <p class="gallery-kicker">Koleksi publik</p>
            <h2 class="font-editorial mt-3 text-3xl font-semibold text-[color:var(--smkn-kretek-deep)] sm:text-4xl">Jelajahi kegiatan</h2>
        </div>
        <p class="text-xs font-semibold tracking-wide text-stone-500">{{ number_format($events->total(), 0, ',', '.') }} KEGIATAN</p>
    </div>

    <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 xl:grid-cols-12">
        @forelse ($events as $event)
            @php
                $coverAlbum = $event->albums->first(fn ($album) => $album->media->isNotEmpty());
                $coverMedia = $coverAlbum?->media->first();
            @endphp
            <article class="group min-w-0 {{ $loop->first ? 'xl:col-span-7' : 'xl:col-span-5' }}">
                <a href="{{ route('public.gallery.event', $event) }}"
                   class="gallery-image relative block {{ $loop->first ? 'aspect-[16/10] xl:aspect-[16/9]' : 'aspect-[4/3]' }} overflow-hidden">
                    @if ($coverMedia)
                        <img src="{{ route('public.gallery.media.file', [$event, $coverAlbum, $coverMedia, 'thumbnail']) }}"
                             alt="{{ $coverMedia->caption ?: ($coverMedia->title ?: 'Dokumentasi '.$event->title) }}"
                             loading="lazy"
                             class="h-full w-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-[linear-gradient(145deg,#e6ebdf,#cbd9cb)]"></div>
                        <span class="absolute bottom-4 left-5 font-editorial text-7xl italic text-[color:var(--smkn-kretek)]/20">GS</span>
                    @endif
                    <span class="absolute left-4 top-4 bg-[color:var(--smkn-cream)] px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.16em] text-[color:var(--smkn-kretek-deep)]">
                        {{ $event->status === 'open' ? 'Sedang berlangsung' : 'Arsip kegiatan' }}
                    </span>
                    <span class="absolute bottom-4 right-4 flex h-10 w-10 items-center justify-center rounded-full bg-[color:var(--smkn-cream)] text-lg text-[color:var(--smkn-kretek-deep)] shadow-sm transition group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </a>

                <div class="flex items-start justify-between gap-4 pt-4">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[color:var(--smkn-kretek)]">{{ $event->starts_at?->format('d M Y') ?? 'Dokumentasi sekolah' }}</p>
                        <h3 class="font-editorial mt-2 break-words text-2xl font-semibold leading-tight text-[color:var(--smkn-kretek-deep)] sm:text-[1.7rem]">
                            <a href="{{ route('public.gallery.event', $event) }}" class="gallery-card-link transition hover:text-[color:var(--smkn-kretek)]">{{ $event->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 max-w-2xl text-sm leading-6 text-stone-600">{{ $event->description ?: 'Dokumentasi kegiatan SMKN 1 Krangkeng.' }}</p>
                        <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.13em] text-stone-500">
                            {{ $event->albums->count() }} album <span class="mx-2 text-[color:var(--smkn-gold-deep)]">/</span> {{ number_format($event->albums->sum('public_media_count'), 0, ',', '.') }} dokumentasi
                        </p>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full border-y border-dashed gallery-rule py-16 text-center">
                <p class="gallery-kicker justify-center">Arsip sekolah</p>
                <h3 class="font-editorial mt-4 text-2xl font-semibold text-[color:var(--smkn-kretek-deep)]">Belum ada dokumentasi publik</h3>
                <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-stone-500">Kegiatan akan muncul di sini setelah dipublikasikan oleh pengelola galeri sekolah.</p>
            </div>
        @endforelse
    </div>

    @if ($events->hasPages())
        <div class="gallery-pagination mt-12">{{ $events->links() }}</div>
    @endif
</section>
@endsection