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

<section class="rounded-2xl border gallery-line bg-white p-5 shadow-sm sm:p-7">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0 max-w-4xl">
            <p class="gallery-eyebrow">{{ $event->title }}</p>
            <h1 class="mt-3 break-words text-3xl font-extrabold leading-tight tracking-[-.04em] text-[color:var(--smkn-kretek-deep)] sm:text-4xl">{{ $album->title }}</h1>
            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-stone-600">{{ $album->description ?: 'Dokumentasi foto dan video kegiatan.' }}</p>
        </div>
        <div class="flex items-center gap-3 rounded-xl bg-[color:var(--smkn-kretek-soft)] px-4 py-3">
            <span class="text-2xl font-extrabold tabular-nums text-[color:var(--smkn-kretek-deep)]">{{ number_format($mediaItems->total(), 0, ',', '.') }}</span>
            <span class="text-[9px] font-extrabold uppercase leading-4 tracking-[.12em] text-[color:var(--smkn-kretek)]">Foto &<br>Video</span>
        </div>
    </div>
</section>

<section>
    <form method="GET" action="{{ route('public.gallery.album', [$event, $album]) }}" class="mb-5 rounded-xl border gallery-line bg-white p-4 sm:p-5">
        <div class="grid gap-3 md:grid-cols-[minmax(0,1fr)_170px_170px_auto]">
            <label class="relative block">
                <span class="sr-only">Cari judul atau keterangan dokumentasi</span>
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/>
                    <path d="m16 16 4.3 4.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <input type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Cari judul atau keterangan foto..."
                       class="h-11 w-full rounded-lg border gallery-line bg-[color:var(--smkn-cream)] pl-10 pr-3 text-sm outline-none transition placeholder:text-stone-400 focus:border-[color:var(--smkn-kretek)] focus:ring-2 focus:ring-[color:var(--smkn-kretek)]/10">
            </label>
            <label>
                <span class="sr-only">Jenis media</span>
                <select name="type" class="h-11 w-full rounded-lg border gallery-line bg-white px-3 text-sm text-[color:var(--gallery-ink)] outline-none focus:border-[color:var(--smkn-kretek)]">
                    <option value="all" @selected($type === 'all')>Semua media</option>
                    <option value="image" @selected($type === 'image')>Foto saja</option>
                    <option value="video" @selected($type === 'video')>Video saja</option>
                </select>
            </label>
            <label>
                <span class="sr-only">Urutan dokumentasi</span>
                <select name="sort" class="h-11 w-full rounded-lg border gallery-line bg-white px-3 text-sm text-[color:var(--gallery-ink)] outline-none focus:border-[color:var(--smkn-kretek)]">
                    <option value="newest" @selected($sort === 'newest')>Terbaru dahulu</option>
                    <option value="oldest" @selected($sort === 'oldest')>Terlama dahulu</option>
                </select>
            </label>
            <button type="submit" class="inline-flex h-11 items-center justify-center rounded-lg bg-[color:var(--smkn-kretek)] px-5 text-xs font-extrabold text-white transition hover:bg-[color:var(--smkn-kretek-deep)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[color:var(--smkn-gold)]">Cari</button>
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t gallery-line pt-3">
            <p class="text-xs text-stone-500"><strong class="text-[color:var(--smkn-kretek-deep)]">{{ number_format($mediaItems->total(), 0, ',', '.') }} hasil</strong> <span>· Pencarian mencakup seluruh isi album</span></p>
            @if ($search !== '' || $type !== 'all' || $sort !== 'newest')
                <a href="{{ route('public.gallery.album', [$event, $album]) }}" class="text-xs font-bold text-[color:var(--smkn-kretek)] underline decoration-[color:var(--smkn-gold-deep)] underline-offset-4">Hapus filter</a>
            @endif
        </div>
    </form>

    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="gallery-heading">Kumpulan dokumentasi</h2>
            <p class="mt-1 text-sm gallery-muted">Pilih foto untuk melihat ukuran penuh.</p>
        </div>
        <p class="text-[10px] font-bold uppercase tracking-[.12em] text-stone-500">{{ $mediaItems->firstItem() ?? 0 }}–{{ $mediaItems->lastItem() ?? 0 }} dari {{ number_format($mediaItems->total(), 0, ',', '.') }}</p>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 xl:grid-cols-4">
        @forelse ($mediaItems as $item)
            @php
                $imageTitle = $item->title ?: 'Dokumentasi foto';
                $imageCaption = trim(collect([$item->title, $item->caption])->filter()->implode(' — '));
            @endphp
            <article class="group min-w-0 overflow-hidden rounded-xl border gallery-line bg-white">
                @if ($item->media_type === 'image')
                    <button type="button"
                            data-gallery-open
                            data-gallery-src="{{ route('public.gallery.media.file', [$event, $album, $item, 'web']) }}"
                            data-gallery-alt="{{ $item->caption ?: $imageTitle }}"
                            data-gallery-caption="{{ $imageCaption }}"
                            aria-label="Lihat foto {{ $imageTitle }}"
                            class="gallery-photo aspect-[4/3] w-full text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-[color:var(--smkn-gold)]">
                        <img src="{{ route('public.gallery.media.file', [$event, $album, $item, 'thumbnail']) }}"
                             alt="{{ $item->caption ?: $imageTitle }}"
                             loading="lazy">
                        <span class="absolute inset-0 flex items-end justify-between bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/55 via-transparent to-transparent p-3 opacity-0 transition duration-300 group-hover:opacity-100 group-focus-visible:opacity-100">
                            <span class="text-[10px] font-extrabold uppercase tracking-[.12em] text-white">Perbesar foto</span>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-base text-[color:var(--smkn-kretek-deep)]">↗</span>
                        </span>
                    </button>
                @else
                    <div class="gallery-photo">
                        <video controls preload="metadata"
                               poster="{{ route('public.gallery.media.file', [$event, $album, $item, 'poster']) }}"
                               class="aspect-video w-full bg-[color:var(--smkn-kretek-deep)]">
                            <source src="{{ route('public.gallery.media.file', [$event, $album, $item, 'web']) }}" type="video/mp4">
                            Browser tidak mendukung pemutaran video.
                        </video>
                    </div>
                @endif

                @if ($item->title || $item->caption || $item->published_at)
                    <div class="p-3.5">
                        @if ($item->title)
                            <h3 class="text-[13px] font-bold leading-snug text-[color:var(--smkn-kretek-deep)]">{{ $item->title }}</h3>
                        @endif
                        @if ($item->caption)
                            <p class="mt-1 line-clamp-2 whitespace-pre-line text-xs leading-5 text-stone-500">{{ $item->caption }}</p>
                        @endif
                        @if ($item->published_at)
                            <p class="mt-2 text-[9px] font-bold uppercase tracking-[.12em] text-stone-400">{{ $item->published_at->format('d M Y') }}</p>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed gallery-line bg-white py-14 text-center">
                <h3 class="text-lg font-bold text-[color:var(--smkn-kretek-deep)]">Dokumentasi tidak ditemukan</h3>
                <p class="mt-2 text-sm text-stone-500">Coba kata kunci lain atau ubah jenis media.</p>
                <a href="{{ route('public.gallery.album', [$event, $album]) }}" class="mt-4 inline-flex text-xs font-extrabold text-[color:var(--smkn-kretek)] underline decoration-[color:var(--smkn-gold-deep)] underline-offset-4">Tampilkan semua dokumentasi</a>
            </div>
        @endforelse
    </div>

    @if ($mediaItems->hasPages())
        <div class="gallery-pagination mt-10">{{ $mediaItems->links() }}</div>
    @endif
</section>

<div id="public-gallery-lightbox"
     class="fixed inset-0 z-[100] hidden items-center justify-center bg-[#071b12]/[.98] p-0 backdrop-blur-xl"
     role="dialog" aria-modal="true" aria-label="Pratinjau foto" aria-hidden="true" hidden>
    <button type="button" data-gallery-backdrop class="absolute inset-0 h-full w-full cursor-default" aria-label="Tutup pratinjau foto"></button>
    <div class="relative z-10 flex h-full max-h-full w-full max-w-[1600px] flex-col px-4 pb-4 pt-3 sm:px-7 sm:pb-6 sm:pt-5 lg:px-10">
        <header class="relative flex shrink-0 items-center justify-between gap-4 border-b border-white/10 pb-3 sm:pb-4">
            <div class="flex min-w-0 items-center gap-3">
                <img src="{{ asset('images/crest-smkn1-krangkeng.webp') }}" alt="Lambang SMKN 1 Krangkeng" class="h-10 w-10 shrink-0 object-contain sm:h-12 sm:w-12">
                <div class="min-w-0">
                    <p class="truncate text-[10px] font-extrabold uppercase tracking-[.16em] text-white sm:text-xs">SMKN 1 Krangkeng</p>
                    <p class="mt-1 truncate text-[9px] font-semibold tracking-[.12em] text-white/45 sm:text-[10px]">GALERI SEKOLAH <span class="mx-1 text-[#F4C84A]">/</span> DOKUMENTASI</p>
                </div>
            </div>
            <button type="button" data-gallery-close class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/15 bg-white/[.06] text-2xl leading-none text-white/80 transition duration-200 hover:border-[#F4C84A] hover:bg-[#F4C84A] hover:text-[#0D2B1D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F4C84A] sm:h-11 sm:w-11" aria-label="Tutup galeri"><span aria-hidden="true">&times;</span></button>
        </header>
        <div class="flex min-h-0 flex-1 flex-col items-center justify-center py-4 sm:py-5">
            <div class="mb-3 flex w-full max-w-6xl items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[.18em] text-[#F4C84A]">Album dokumentasi</p>
                    <p class="mt-1 truncate text-xs font-semibold text-white/75 sm:text-sm">{{ $album->title }}</p>
                </div>
                <span class="hidden shrink-0 border-l border-[#F4C84A]/70 pl-3 text-[9px] font-bold uppercase tracking-[.14em] text-white/45 sm:block">Momen sekolah, tersimpan di sini</span>
            </div>
            <div class="relative flex min-h-0 w-full flex-1 items-center justify-center">
                <button type="button" data-gallery-prev class="absolute left-0 z-20 flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-[#0D2B1D]/80 text-2xl leading-none text-white shadow-lg backdrop-blur-md transition duration-200 hover:border-[#F4C84A] hover:bg-[#F4C84A] hover:text-[#0D2B1D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F4C84A] sm:left-3 sm:h-12 sm:w-12" aria-label="Foto sebelumnya"><span aria-hidden="true">‹</span></button>
                <img data-gallery-image src="" alt="" class="block max-h-[calc(100dvh-12rem)] max-w-[calc(100vw-5.5rem)] select-none object-contain opacity-0 transition-opacity duration-200 sm:max-h-[calc(100dvh-13rem)] sm:max-w-[calc(100vw-10rem)]" draggable="false">
                <p data-gallery-image-error class="hidden max-w-sm rounded-lg border border-white/15 bg-white/[.06] px-5 py-4 text-center text-sm text-white/75">Foto tidak dapat dimuat.</p>
                <button type="button" data-gallery-next class="absolute right-0 z-20 flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-[#0D2B1D]/80 text-2xl leading-none text-white shadow-lg backdrop-blur-md transition duration-200 hover:border-[#F4C84A] hover:bg-[#F4C84A] hover:text-[#0D2B1D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F4C84A] sm:right-3 sm:h-12 sm:w-12" aria-label="Foto berikutnya"><span aria-hidden="true">›</span></button>
            </div>
            <div class="mt-4 flex w-full max-w-6xl items-center justify-between gap-4 border-t border-white/10 pt-3">
                <div class="min-w-0 flex-1">
                    <p class="text-[9px] font-extrabold uppercase tracking-[.16em] text-[#F4C84A]">Catatan dokumentasi</p>
                    <p data-gallery-caption class="mt-1 truncate text-xs text-white/75 sm:text-sm"></p>
                </div>
                <div class="shrink-0 rounded-full border border-[#F4C84A]/35 bg-[#F4C84A]/[.08] px-3 py-2 text-[10px] font-extrabold tabular-nums tracking-[.12em] text-[#F4C84A]"><span data-gallery-counter></span></div>
            </div>
        </div>
        <div class="flex shrink-0 items-center justify-center border-t border-white/[.07] pt-3">
            <span class="h-[2px] w-8 rounded-full bg-[#F4C84A]"></span><span class="mx-3 text-[9px] font-bold uppercase tracking-[.2em] text-white/30">SMKN 1 Krangkeng</span><span class="h-[2px] w-8 rounded-full bg-[#F4C84A]"></span>
        </div>
    </div>
</div>
@endsection