<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#143E2A">
    <title>@yield('page-title', 'Dashboard') · {{ config('app.name', 'Galeri Sekolah') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --smkn-green: #1F5C3D;
            --smkn-green-deep: #143E2A;
            --smkn-green-soft: #E7F4ED;
            --smkn-gold: #F4C84A;
            --smkn-cream: #FAF7F0;
            --smkn-ink: #342F29;
        }

        body { background: #F7F6F0; color: var(--smkn-ink); }
        .app-sidebar {
            background:
                radial-gradient(circle at 0% 0%, rgba(244, 200, 74, .13), transparent 27rem),
                linear-gradient(165deg, #194F36 0%, #143E2A 55%, #102F20 100%);
        }
        .app-brand-mark {
            background: var(--smkn-gold);
            color: var(--smkn-green-deep);
            box-shadow: 0 8px 22px rgba(0, 0, 0, .16);
        }
        .app-nav-link {
            display: flex;
            align-items: center;
            gap: .85rem;
            min-height: 2.85rem;
            border-radius: .9rem;
            padding: .72rem .9rem;
            color: rgba(255, 255, 255, .76);
            font-size: .875rem;
            font-weight: 600;
            transition: background .18s ease, color .18s ease, transform .18s ease;
        }
        .app-nav-link:hover {
            background: rgba(255, 255, 255, .10);
            color: #fff;
            transform: translateX(2px);
        }
        .app-nav-link.is-active {
            background: var(--smkn-gold);
            color: var(--smkn-green-deep);
            box-shadow: 0 7px 18px rgba(0, 0, 0, .12);
        }
        .app-nav-link svg { opacity: .88; }
        .app-nav-link.is-active svg { opacity: 1; }
        .app-nav-sub {
            display: flex;
            align-items: center;
            gap: .65rem;
            margin: .2rem 0 .2rem 2.7rem;
            border-radius: .7rem;
            padding: .6rem .75rem;
            color: rgba(255, 255, 255, .62);
            font-size: .77rem;
            font-weight: 600;
            transition: background .18s ease, color .18s ease;
        }
        .app-nav-sub:hover, .app-nav-sub.is-active {
            background: rgba(255, 255, 255, .10);
            color: #fff;
        }
        .app-mobile-menu {
            border: 1px solid #E7E3D8;
            background: #fff;
            box-shadow: 0 18px 45px rgba(20, 62, 42, .14);
        }
        .app-user-chip {
            border: 1px solid rgba(255, 255, 255, .13);
            background: rgba(255, 255, 255, .08);
        }
        .app-topbar {
            border-bottom: 1px solid rgba(226, 224, 214, .85);
            background: rgba(250, 249, 244, .92);
            backdrop-filter: blur(16px);
        }
        .app-status-success {
            border-color: #CDE4D5;
            background: #EDF7F0;
            color: #205C3D;
        }
        .app-main-card {
            border: 1px solid #E8E5DC;
            background: #fff;
            box-shadow: 0 5px 18px rgba(52, 47, 41, .035);
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>
<body class="min-h-screen antialiased">
@php
    $layoutUser = auth()->user();
    $layoutRoles = $layoutUser->getRoleNames()->map(
        fn ($role) => \Illuminate\Support\Str::headline($role)
    );
    $layoutCanSeeEvents = config('events.enabled')
        && ($layoutUser->can('events.create') || $layoutUser->hasAnyRole(['teacher', 'student']));
@endphp

<div class="min-h-screen">
    <aside class="app-sidebar fixed inset-y-0 left-0 z-30 hidden w-[17.5rem] flex-col lg:flex">
        <div class="border-b border-white/10 px-6 py-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="app-brand-mark flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-sm font-black tracking-wide">GS</span>
                <span class="min-w-0">
                    <span class="block truncate text-[13px] font-extrabold tracking-[.12em] text-white">GALERI SEKOLAH</span>
                    <span class="mt-1 block text-xs font-medium text-white/55">SMKN 1 Krangkeng</span>
                </span>
            </a>
        </div>

        <div class="px-4 pt-7">
            <p class="px-3 text-[10px] font-extrabold uppercase tracking-[.2em] text-white/40">Ruang kerja</p>
            <nav class="mt-3 space-y-1" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}"
                   @if (request()->routeIs('dashboard')) aria-current="page" @endif
                   class="app-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                    </svg>
                    Dashboard
                </a>

                @if (config('events.enabled'))
                    <a href="{{ route('public.gallery.index') }}" class="app-nav-link">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/>
                        </svg>
                        Lihat Galeri Publik
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#F4C84A]"></span>
                    </a>
                @endif

                @if ($layoutCanSeeEvents)
                    <a href="{{ route('events.index') }}"
                       @if (request()->routeIs('events.*')) aria-current="page" @endif
                       class="app-nav-link {{ request()->routeIs('events.*') ? 'is-active' : '' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        Kegiatan
                    </a>
                @endif

                @can('users.view')
                    <a href="{{ route('admin.accounts.index') }}"
                       @if (request()->routeIs('admin.accounts.*')) aria-current="page" @endif
                       class="app-nav-link {{ request()->routeIs('admin.accounts.*') ? 'is-active' : '' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="10" cy="7" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 8v6m3-3h-6"/>
                        </svg>
                        Manajemen Akun
                    </a>
                    @can('users.create')
                        <a href="{{ route('admin.accounts.import') }}"
                           @if (request()->routeIs('admin.accounts.import')) aria-current="page" @endif
                           class="app-nav-sub {{ request()->routeIs('admin.accounts.import') ? 'is-active' : '' }}">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#F4C84A]"></span>
                            Import Akun
                        </a>
                    @endcan
                @endcan
            </nav>

            <p class="mt-8 px-3 text-[10px] font-extrabold uppercase tracking-[.2em] text-white/40">Personal</p>
            <nav class="mt-3 space-y-1" aria-label="Pengaturan akun">
                <a href="{{ route('profile.edit') }}"
                   @if (request()->routeIs('profile.*')) aria-current="page" @endif
                   class="app-nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    Profil Saya
                </a>
            </nav>
        </div>

        <div class="mt-auto p-4">
            <div class="app-user-chip rounded-2xl p-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-sm font-extrabold text-white ring-1 ring-inset ring-white/15">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($layoutUser->name, 0, 1)) }}
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-white">{{ $layoutUser->name }}</span>
                        <span class="mt-0.5 block truncate text-xs text-white/55">{{ '@'.$layoutUser->username }}</span>
                    </span>
                </div>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @forelse ($layoutRoles as $role)
                        <span class="rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-bold text-[#F4D77A]">{{ $role }}</span>
                    @empty
                        <span class="text-xs text-white/55">Belum ada role</span>
                    @endforelse
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/15 px-4 py-2.5 text-sm font-semibold text-white/75 transition hover:border-white/30 hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                    Keluar dari akun
                </button>
            </form>
            <p class="mt-4 text-center text-[10px] font-medium tracking-wide text-white/30">SMKN 1 KRANGKENG · GALERI DIGITAL</p>
        </div>
    </aside>

    <div class="min-h-screen min-w-0 lg:pl-[17.5rem]">
        <header class="app-topbar sticky top-0 z-20">
            <div class="mx-auto flex max-w-screen-2xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="app-brand-mark flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-black lg:hidden">GS</span>
                    <div class="min-w-0">
                        <p class="text-[10px] font-extrabold uppercase tracking-[.2em] text-[#1F5C3D]">@yield('page-kicker', 'SMKN 1 Krangkeng')</p>
                        <h1 class="mt-1 truncate text-lg font-extrabold tracking-tight text-[#342F29] sm:text-xl">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-description')
                            <p class="mt-0.5 hidden text-xs text-[#817D72] sm:block">@yield('page-description')</p>
                        @endif
                    </div>
                </div>

                <div class="hidden items-center gap-3 sm:flex">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-full border border-[#E6E2D8] bg-white/80 py-1.5 pl-1.5 pr-4 transition hover:border-[#C5DCCB] hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E7F4ED] text-xs font-extrabold text-[#1F5C3D]">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($layoutUser->name, 0, 1)) }}
                        </span>
                        <span class="max-w-36 truncate text-xs font-bold text-[#514D43]">{{ $layoutUser->name }}</span>
                    </a>
                </div>

                <details class="relative sm:hidden">
                    <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-xl border border-[#E6E2D8] bg-white text-[#143E2A] shadow-sm" aria-label="Buka menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </summary>
                    <nav class="app-mobile-menu absolute right-0 top-12 z-50 flex w-64 flex-col gap-1 rounded-2xl p-2" aria-label="Navigasi mobile">
                        <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-[#E7F4ED] text-[#1F5C3D]' : 'text-slate-600 hover:bg-slate-50' }}">Dashboard</a>
                        @if (config('events.enabled'))
                            <a href="{{ route('public.gallery.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Galeri Publik</a>
                        @endif
                        @if ($layoutCanSeeEvents)
                            <a href="{{ route('events.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('events.*') ? 'bg-[#E7F4ED] text-[#1F5C3D]' : 'text-slate-600 hover:bg-slate-50' }}">Kegiatan</a>
                        @endif
                        @can('users.view')
                            <a href="{{ route('admin.accounts.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('admin.accounts.*') ? 'bg-[#E7F4ED] text-[#1F5C3D]' : 'text-slate-600 hover:bg-slate-50' }}">Manajemen Akun</a>
                            @can('users.create')
                                <a href="{{ route('admin.accounts.import') }}" class="rounded-xl px-3 py-2.5 pl-6 text-xs font-semibold text-slate-500 hover:bg-slate-50">Import Akun</a>
                            @endcan
                        @endcan
                        <a href="{{ route('profile.edit') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('profile.*') ? 'bg-[#E7F4ED] text-[#1F5C3D]' : 'text-slate-600 hover:bg-slate-50' }}">Profil Saya</a>
                        <div class="my-1 border-t border-slate-100"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-rose-700 hover:bg-rose-50">Keluar</button>
                        </form>
                    </nav>
                </details>
            </div>
        </header>

        <main class="mx-auto w-full min-w-0 max-w-screen-2xl space-y-7 px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-9">
            @if (session('status'))
                <div role="status" class="app-status-success flex items-start gap-3 rounded-2xl border px-5 py-4 text-sm">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#1F5C3D] text-xs font-black text-white">✓</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                    <p class="font-bold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <footer class="border-t border-[#E8E5DC] pt-5 text-center text-[11px] font-medium tracking-wide text-[#A19B8D]">
                GALERI SEKOLAH · SMKN 1 KRANGKENG
            </footer>
        </main>
    </div>
</div>
</body>
</html>
