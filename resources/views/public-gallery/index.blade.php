@extends('public-gallery.layout')

@section('page-title', 'Galeri Publik')
@section('meta-description', 'Lihat dokumentasi kegiatan dan album foto/video yang telah dipublikasikan oleh SMKN 1 Krangkeng.')

@section('content')
@php
    $featuredEvent = $events->getCollection()->first();
    $featuredAlbum = $featuredEvent?->albums->first(fn ($album) => $album->media->isNotEmpty());
    $featuredMedia = $featuredAlbum?->media->first();
@endphp

<section class="relative isolate overflow-hidden rounded-[2rem] bg-[color:var(--smkn-kretek-deep)] shadow-2xl shadow-[color:var(--smkn-kretek-deep)]/20">
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-[color:var(--smkn-kretek-deep)] via-[color:var(--smkn-kretek-deep)] to-[color:var(--smkn-kretek)]"></div>
    <div class="dot-pattern absolute inset-0 -z-10 opacity-60"></div>
    <div class="absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-[color:var(--smkn-gold)]/15 blur-3xl"></div>
    <div class="grid lg:grid-cols-[1.02fr_0.98fr]">
        <div class="relative z-10 flex min-w-0 flex-col justify-center px-6 py-10 sm:px-10 sm:py-14 lg:px-12 lg:py-16">
            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-[color:var(--smkn-gold)]/40 bg-[color:var(--smkn-gold)]/10 px-3.5 py-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[color:var(--smkn-gold)]">
                <span class="h-1.5 w-1.5 rounded-full bg-[color:var(--smkn-gold)]"></span>
                Dokumentasi resmi sekolah
            </span>
            <h1 class="font-script mt-6 max-w-2xl text-5xl font-bold leading-[1.1] text-white sm:text-6xl lg:text-7xl">
                Setiap kegiatan <span class="text-[color:var(--smkn-gold)]">punya cerita.</span>
            </h1>
            <p class="mt-5 max-w-xl text-sm leading-7 text-emerald-50/85 sm:text-base">
                Jelajahi momen, karya, dan perjalanan SMKN 1 Krangkeng melalui dokumentasi foto dan video pilihan.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#kegiatan" class="group inline-flex items-center gap-2 rounded-full bg-[color:var(--smkn-gold)] px-6 py-3 text-sm font-extrabold text-[color:var(--smkn-kretek-deep)] shadow-xl shadow-black/25 transition hover:-translate-y-0.5 hover:bg-white">
                    Jelajahi dokumentasi
                    <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span>
                </a>
                <span class="text-xs font-medium text-white/60">Terbuka untuk publik</span>
            </div>
            <div class="mt-10 flex flex-wrap gap-x-8 gap-y-3 border-t border-[color:var(--smkn-gold)]/25 pt-6">
                <div>
                    <p class="text-2xl font-extrabold text-[color:var(--smkn-gold)]">{{ number_format($events->total(), 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-white/65">Kegiatan publik</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-[color:var(--smkn-gold)]">{{ number_format($events->getCollection()->sum(fn ($event) => $event->albums->sum('public_media_count')), 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-white/65">Dokumentasi pada halaman ini</p>
                </div>
            </div>
        </div>

        <div class="relative min-h-[300px] overflow-hidden sm:min-h-[390px] lg:min-h-[520px]">
            @if ($featuredMedia)
                <img src="{{ route('public.gallery.media.file', [$featuredEvent, $featuredAlbum, $featuredMedia, 'thumbnail']) }}"
                     alt="{{ $featuredMedia->caption ?: ($featuredMedia->title ?: 'Dokumentasi kegiatan sekolah') }}"
                     class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[color:var(--smkn-kretek-deep)] via-[color:var(--smkn-kretek-deep)]/15 to-transparent lg:bg-gradient-to-r lg:from-[color:var(--smkn-kretek-deep)]/70 lg:via-transparent lg:to-transparent"></div>
                <div class="absolute left-0 top-0 h-1.5 w-24 rounded-br-full bg-[color:var(--smkn-gold)]"></div>
                <div class="absolute inset-x-5 bottom-5 rounded-2xl border border-white/20 bg-[color:var(--smkn-kretek-deep)]/70 p-5 text-white shadow-xl backdrop-blur-md sm:inset-x-8 sm:bottom-8">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[color:var(--smkn-gold)]">Dokumentasi terbaru</p>
                    <p class="mt-2 text-lg font-bold">{{ $featuredEvent->title }}</p>
                    <p class="mt-1 text-xs text-white/70">{{ $featuredEvent->starts_at?->format('d M Y') ?? 'Kegiatan sekolah' }}</p>
                </div>
            @else
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,_rgba(244,200,74,.35),_transparent_30%),radial-gradient(circle_at_30%_80%,_rgba(46,125,82,.55),_transparent_38%)]"></div>
                <div class="absolute -right-12 top-12 h-64 w-64 rounded-full border border-[color:var(--smkn-gold)]/25"></div>
                <div class="absolute right-12 top-28 h-44 w-44 rounded-full border border-[color:var(--smkn-gold)]/25"></div>
                <div class="absolute bottom-10 left-8 text-8xl font-black tracking-tighter text-[color:var(--smkn-gold)]/15 sm:text-9xl">GS</div>
            @endif
        </div>
    </div>
</section>

<section id="kegiatan" class="scroll-mt-28 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[color:var(--smkn-kretek)]">Arsip sekolah</p>
            <h2 class="mt-2 text-2xl font-black tracking-tight text-[color:var(--smkn-kretek-deep)] sm:text-3xl">Jelajahi kegiatan</h2>
            <p class="mt-2 text-sm text-slate-500">Cerita dan dokumentasi yang telah dipublikasikan.</p>
        </div>
        <span class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 shadow-sm">
            {{ number_format($events->total(), 0, ',', '.') }} kegiatan
        </span>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($events as $event)
            @php
                $coverAlbum = $event->albums->first(fn ($album) => $album->media->isNotEmpty());
                $coverMedia = $coverAlbum?->media->first();
            @endphp
            <article class="group flex min-w-0 flex-col overflow-hidden rounded-[1.6rem] border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.03] transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-[color:var(--smkn-kretek-deep)]/15">
                <a href="{{ route('public.gallery.event', $event) }}" class="relative block aspect-[16/10] overflow-hidden bg-gradient-to-br from-[color:var(--smkn-kretek-soft)] via-[color:var(--smkn-kretek-soft)] to-[#bfe3cf]">
                    @if ($coverMedia)
                        <img src="{{ route('public.gallery.media.file', [$event, $coverAlbum, $coverMedia, 'thumbnail']) }}"
                             alt="{{ $coverMedia->caption ?: ($coverMedia->title ?: 'Dokumentasi '.$event->title) }}"
                             loading="lazy"
                             class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    @else
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,_rgba(244,200,74,.35),_transparent_35%),linear-gradient(135deg,#E7F4ED,#bfe3cf)]"></div>
                        <span class="absolute bottom-3 left-5 text-7xl font-black tracking-tighter text-[color:var(--smkn-kretek)]/15">GS</span>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-[color:var(--smkn-kretek-deep)]/75 via-[color:var(--smkn-kretek-deep)]/5 to-transparent"></div>
                    <div class="absolute inset-x-4 top-4 flex items-center justify-between gap-2">
                        <span class="rounded-full bg-[color:var(--smkn-gold)] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[color:var(--smkn-kretek-deep)] shadow-sm shadow-sm">Publik</span>
                        <span class="rounded-full bg-[color:var(--smkn-kretek-deep)]/45 px-3 py-1.5 text-[10px] font-semibold text-white backdrop-blur">{{ $event->status === 'open' ? 'Sedang dibuka' : 'Arsip kegiatan' }}</span>
                    </div>
                    <div class="absolute inset-x-5 bottom-5">
                        <p class="text-xs font-semibold text-emerald-100">{{ $event->starts_at?->format('d M Y') ?? 'Dokumentasi sekolah' }}</p>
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
                        <span aria-hidden="true" class="text-lg leading-none transition group-hover:translate-x-1">→</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-[1.6rem] border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[color:var(--smkn-kretek-soft)] text-2xl text-[color:var(--smkn-kretek)]">◎</div>
                <h3 class="mt-5 text-lg font-bold text-slate-900">Belum ada dokumentasi publik</h3>
                <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-500">
                    Kegiatan akan tampil di sini setelah diatur menjadi Publik dan memiliki foto atau video yang telah disetujui serta dipublikasikan.
                </p>
            </div>
        @endforelse
    </div>

    @if ($events->hasPages())
        <div>{{ $events->links() }}</div>
    @endif
</section>
@endsection
