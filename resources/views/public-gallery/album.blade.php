@extends('public-gallery.layout')

@section('page-title', $album->title)
@section('meta-description', 'Album '.$album->title.' pada kegiatan '.$event->title.' · Galeri Sekolah SMKN 1 Krangkeng.')

@section('content')
<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-semibold text-stone-500">
    <a href="{{ route('public.gallery.index') }}" class="transition hover:text-[color:var(--smkn-kretek)]">Galeri</a>
    <span class="text-[color:var(--smkn-gold-deep)]">/</span>
    <a href="{{ route('public.gallery.event', $event) }}" class="max-w-[36vw] truncate transition hover:text-[color:var(--smkn-kretek)]">{{ $event->title }}</a>
    <span class="text-[color:var(--smkn-gold-deep)]">/</span>
    <span class="max-w-[34vw] truncate text-[color:var(--smkn-kretek-deep)]">{{ $album->title }}</span>
</nav>

<section class="grid gap-6 border-b gallery-rule pb-8 sm:gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
    <div class="max-w-4xl">
        <p class="gallery-kicker">{{ $event->title }}</p>
        <h1 class="font-editorial mt-4 break-words text-4xl font-semibold leading-[1.08] text-[color:var(--smkn-kretek-deep)] sm:text-5xl lg:text-6xl">{{ $album->title }}</h1>
        <p class="mt-5 max-w-2xl whitespace-pre-line text-sm leading-7 text-stone-600 sm:text-base">{{ $album->description ?: 'Dokumentasi foto dan video kegiatan.' }}</p>
    </div>
    <div class="flex items-center gap-4 lg:pb-1">
        <div class="h-10 w-px bg-[color:var(--smkn-gold)]"></div>
        <div>
            <p class="font-editorial text-3xl text-[color:var(--smkn-kretek-deep)]">{{ number_format($mediaItems->total(), 0, ',', '.') }}</p>
            <p class="mt-1 text-[9px] font-extrabold uppercase tracking-[0.16em] text-stone-500">Dokumentasi</p>
        </div>
    </div>
</section>

<section>
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="gallery-kicker">Arsip visual</p>
            <h2 class="font-editorial mt-3 text-3xl font-semibold text-[color:var(--smkn-kretek-deep)] sm:text-4xl">Foto dan video</h2>
        </div>
        <p class="text-xs font-medium text-stone-500">Pilih foto untuk melihat ukuran penuh</p>
    </div>

    <div class="grid gap-x-5 gap-y-8 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($mediaItems as $item)
            @php
                $imageTitle = $item->title ?: 'Dokumentasi foto';
                $imageCaption = trim(collect([$item->title, $item->caption])->filter()->implode(' — '));
            @endphp
            <article class="group min-w-0">
                @if ($item->media_type === 'image')
                    <button type="button"
                            data-gallery-open
                            data-gallery-src="{{ route('public.gallery.media.file', [$event, $album, $item, 'web']) }}"
                            data-gallery-alt="{{ $item->caption ?: $imageTitle }}"
                            data-gallery-caption="{{ $imageCaption }}"
                            aria-label="Lihat foto {{ $imageTitle }}"
                            class="gallery-image relative block aspect-[4/3] w-full overflow-hidden text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-[color:var(--smkn-gold)] {{ $mediaItems->total() === 1 ? 'sm:col-span-2 xl:col-span-2' : '' }}">
                        <img src="{{ route('public.gallery.media.file', [$event, $album, $item, 'thumbnail']) }}"
                             alt="{{ $item->caption ?: $imageTitle }}"
                             loading="lazy"
                             class="h-full w-full object-cover">
                        <span class="absolute inset-0 flex items-end justify-between bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/55 via-transparent to-transparent p-4 opacity-0 transition duration-300 group-hover:opacity-100 group-focus-visible:opacity-100">
                            <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-white">Lihat foto</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[color:var(--smkn-cream)] text-lg text-[color:var(--smkn-kretek-deep)]">↗</span>
                        </span>
                    </button>
                @else
                    <div class="gallery-image relative overflow-hidden">
                        <video controls preload="metadata"
                               poster="{{ route('public.gallery.media.file', [$event, $album, $item, 'poster']) }}"
                               class="aspect-video w-full bg-[color:var(--smkn-kretek-deep)]">
                            <source src="{{ route('public.gallery.media.file', [$event, $album, $item, 'web']) }}" type="video/mp4">
                            Browser tidak mendukung pemutaran video.
                        </video>
                    </div>
                @endif

                @if ($item->title || $item->caption || $item->published_at)
                    <div class="border-b gallery-rule py-3">
                        @if ($item->title)
                            <h3 class="text-sm font-bold text-[color:var(--smkn-kretek-deep)]">{{ $item->title }}</h3>
                        @endif
                        @if ($item->caption)
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-stone-500">{{ $item->caption }}</p>
                        @endif
                        @if ($item->published_at)
                            <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.12em] text-stone-400">{{ $item->published_at->format('d M Y') }}</p>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <div class="col-span-full border-y border-dashed gallery-rule py-14 text-center">
                <h3 class="font-editorial text-2xl font-semibold text-[color:var(--smkn-kretek-deep)]">Belum ada dokumentasi publik</h3>
                <p class="mt-2 text-sm text-stone-500">Foto dan video akan muncul di sini setelah dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    @if ($mediaItems->hasPages())
        <div class="gallery-pagination mt-12">{{ $mediaItems->links() }}</div>
    @endif
</section>

<div id="public-gallery-lightbox"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-[color:var(--smkn-kretek-deep)]/95 p-3 backdrop-blur-md sm:p-6"
     role="dialog"
     aria-modal="true"
     aria-label="Pratinjau foto"
     aria-hidden="true"
     hidden>
    <button type="button"
            data-gallery-backdrop
            class="absolute inset-0 h-full w-full cursor-default"
            aria-label="Tutup pratinjau foto"></button>

    <div class="relative z-10 flex max-h-full w-full max-w-7xl flex-col">
        <div class="mb-3 flex items-center justify-between gap-4 border-b border-white/15 pb-3 text-white sm:mb-5 sm:pb-4">
            <div class="min-w-0">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[color:var(--smkn-gold)]">Pratinjau dokumentasi</p>
                <p class="mt-1 truncate text-xs font-medium text-white/70 sm:text-sm">{{ $album->title }}</p>
            </div>
            <button type="button"
                    data-gallery-close
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/20 bg-white/10 text-2xl leading-none text-white transition hover:border-[color:var(--smkn-gold)] hover:bg-[color:var(--smkn-gold)] hover:text-[color:var(--smkn-kretek-deep)] focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    aria-label="Tutup galeri">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div class="relative flex min-h-0 flex-1 items-center justify-center">
            <button type="button"
                    data-gallery-prev
                    class="absolute left-1 z-20 flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-[color:var(--smkn-kretek-deep)]/75 text-2xl leading-none text-white shadow-lg backdrop-blur transition hover:border-[color:var(--smkn-gold)] hover:bg-[color:var(--smkn-gold)] hover:text-[color:var(--smkn-kretek-deep)] focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-4 sm:h-12 sm:w-12"
                    aria-label="Foto sebelumnya">
                <span aria-hidden="true">‹</span>
            </button>

            <img data-gallery-image
                 src=""
                 alt=""
                 class="max-h-[calc(100dvh-10rem)] max-w-[calc(100vw-2rem)] select-none object-contain sm:max-h-[calc(100dvh-11rem)] sm:max-w-[calc(100vw-8rem)]"
                 draggable="false">

            <button type="button"
                    data-gallery-next
                    class="absolute right-1 z-20 flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-[color:var(--smkn-kretek-deep)]/75 text-2xl leading-none text-white shadow-lg backdrop-blur transition hover:border-[color:var(--smkn-gold)] hover:bg-[color:var(--smkn-gold)] hover:text-[color:var(--smkn-kretek-deep)] focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-4 sm:h-12 sm:w-12"
                    aria-label="Foto berikutnya">
                <span aria-hidden="true">›</span>
            </button>
        </div>

        <div class="mt-3 flex items-center justify-between gap-4 border-t border-white/15 pt-3 text-white sm:mt-5 sm:pt-4">
            <p data-gallery-caption class="min-w-0 flex-1 truncate text-xs text-white/75 sm:text-sm"></p>
            <p data-gallery-counter class="shrink-0 text-xs font-bold tabular-nums text-[color:var(--smkn-gold)]"></p>
        </div>
    </div>
</div>
@endsection