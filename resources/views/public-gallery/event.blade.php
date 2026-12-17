@extends('public-gallery.layout')

@section('page-title', $event->title)
@section('meta-description', $event->description ?: 'Dokumentasi kegiatan '.$event->title.' dari SMKN 1 Krangkeng.')

@section('content')
@php
    $featuredAlbum = $albums->first(fn ($album) => $album->media->isNotEmpty());
    $featuredMedia = $featuredAlbum?->media->first();
@endphp

<nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-stone-500">
    <a href="{{ route('public.gallery.index') }}" class="transition hover:text-[color:var(--smkn-kretek)]">Galeri</a>
    <span class="text-[color:var(--smkn-gold-deep)]">/</span>
    <span class="max-w-[65vw] truncate text-[color:var(--smkn-kretek-deep)]">{{ $event->title }}</span>
</nav>

<section class="relative isolate flex min-h-[390px] items-end overflow-hidden bg-[color:var(--smkn-kretek-deep)] sm:min-h-[470px]">
    @if ($featuredMedia)
        <img src="{{ route('public.gallery.media.file', [$event, $featuredAlbum, $featuredMedia, 'web']) }}"
             alt="{{ $featuredMedia->caption ?: ($featuredMedia->title ?: 'Dokumentasi '.$event->title) }}"
             fetchpriority="high"
             class="absolute inset-0 -z-20 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[color:var(--smkn-kretek-deep)]/90 via-[color:var(--smkn-kretek-deep)]/55 to-[color:var(--smkn-kretek-deep)]/10"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/75 via-transparent to-[color:var(--smkn-kretek-deep)]/10"></div>
    @else
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(135deg,#0D2B1D,#1F5C3D)]"></div>
        <div class="absolute right-8 top-8 -z-10 h-64 w-64 rounded-full border border-[color:var(--smkn-gold)]/20 sm:right-16 sm:top-12"></div>
        <div class="absolute right-20 top-20 -z-10 h-40 w-40 rounded-full border border-[color:var(--smkn-gold)]/20 sm:right-28 sm:top-24"></div>
    @endif

    <div class="w-full px-6 py-9 sm:px-10 sm:py-12 lg:px-14 lg:py-14">
        <p class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[color:var(--smkn-gold)]">
            <span class="h-px w-7 bg-[color:var(--smkn-gold)]"></span> Kegiatan sekolah
        </p>
        <h1 class="font-editorial mt-4 max-w-4xl break-words text-4xl font-semibold leading-[1.08] text-white sm:text-5xl lg:text-6xl">{{ $event->title }}</h1>
        <p class="mt-5 max-w-2xl whitespace-pre-line text-sm leading-7 text-white/80 sm:text-base">{{ $event->description ?: 'Dokumentasi kegiatan SMKN 1 Krangkeng.' }}</p>
        <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-white/20 pt-5 text-[11px] font-semibold uppercase tracking-[0.12em] text-white/75">
            <span>{{ $event->starts_at?->format('d M Y') ?? 'Tanggal kegiatan' }}</span>
            <span>{{ $albums->count() }} album publik</span>
            <a href="#daftar-album" class="inline-flex items-center gap-2 text-[color:var(--smkn-gold)] transition hover:gap-3">Lihat album <span aria-hidden="true">↓</span></a>
        </div>
    </div>
</section>

<section id="daftar-album" class="scroll-mt-28">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4 border-b gallery-rule pb-5">
        <div>
            <p class="gallery-kicker">Kumpulan cerita</p>
            <h2 class="font-editorial mt-3 text-3xl font-semibold text-[color:var(--smkn-kretek-deep)] sm:text-4xl">Album kegiatan</h2>
            <p class="mt-2 text-sm text-stone-500">Pilih satu album untuk melihat seluruh foto dan video.</p>
        </div>
        <p class="text-xs font-bold uppercase tracking-[0.15em] text-stone-500">{{ $albums->count() }} ALBUM</p>
    </div>

    <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($albums as $album)
            @php $coverMedia = $album->media->first(); @endphp
            <article class="group min-w-0">
                <a href="{{ route('public.gallery.album', [$event, $album]) }}"
                   class="gallery-image relative block aspect-[4/3] overflow-hidden">
                    @if ($coverMedia)
                        <img src="{{ route('public.gallery.media.file', [$event, $album, $coverMedia, 'thumbnail']) }}"
                             alt="{{ $coverMedia->caption ?: ($coverMedia->title ?: 'Sampul album '.$album->title) }}"
                             loading="lazy"
                             class="h-full w-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-[linear-gradient(145deg,#e6ebdf,#cbd9cb)]"></div>
                        <span class="absolute bottom-4 left-5 font-editorial text-7xl italic text-[color:var(--smkn-kretek)]/20">GS</span>
                    @endif
                    <span class="absolute left-4 top-4 bg-[color:var(--smkn-cream)] px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[0.15em] text-[color:var(--smkn-kretek-deep)]">Album publik</span>
                    <span class="absolute bottom-4 right-4 bg-[color:var(--smkn-kretek-deep)]/80 px-3 py-2 text-[10px] font-bold tracking-wide text-white backdrop-blur">{{ number_format($album->public_media_count, 0, ',', '.') }} MEDIA</span>
                </a>
                <div class="flex items-start justify-between gap-4 border-b gallery-rule py-4">
                    <div class="min-w-0">
                        <h3 class="font-editorial break-words text-2xl font-semibold leading-tight text-[color:var(--smkn-kretek-deep)]">
                            <a href="{{ route('public.gallery.album', [$event, $album]) }}" class="transition hover:text-[color:var(--smkn-kretek)]">{{ $album->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 whitespace-pre-line text-sm leading-6 text-stone-500">{{ $album->description ?: 'Dokumentasi foto dan video kegiatan.' }}</p>
                    </div>
                    <a href="{{ route('public.gallery.album', [$event, $album]) }}" aria-label="Buka album {{ $album->title }}"
                       class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border gallery-rule text-lg text-[color:var(--smkn-kretek)] transition group-hover:border-[color:var(--smkn-gold)] group-hover:bg-[#fff9e7]">↗</a>
                </div>
            </article>
        @empty
            <div class="col-span-full border-y border-dashed gallery-rule py-14 text-center">
                <h3 class="font-editorial text-2xl font-semibold text-[color:var(--smkn-kretek-deep)]">Belum ada album publik</h3>
                <p class="mt-2 text-sm text-stone-500">Album akan tampil setelah dokumentasinya dipublikasikan.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection