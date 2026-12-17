@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-kicker', 'Ruang kerja')
@section('page-description', 'Ringkasan akun dan akses Galeri Sekolah.')

@section('content')
@php
    $dashboardRoles = $user->getRoleNames()->map(
        fn ($role) => \Illuminate\Support\Str::headline($role)
    );
    $dashboardInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1));
    $canSeeEvents = config('events.enabled')
        && ($user->can('events.create') || $user->hasAnyRole(['teacher', 'student']));
@endphp

<div class="space-y-8">
    <section class="relative isolate overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-[#1F5C3D] via-[#174A32] to-[#102F20] px-6 py-7 text-white shadow-[0_18px_45px_rgba(20,62,42,.16)] sm:px-9 sm:py-9">
        <div class="pointer-events-none absolute -right-20 -top-28 h-80 w-80 rounded-full border-[42px] border-white/[.06]"></div>
        <div class="pointer-events-none absolute -bottom-36 right-48 h-72 w-72 rounded-full border-[34px] border-[#F4C84A]/10"></div>
        <div class="pointer-events-none absolute right-8 top-8 h-3 w-3 rounded-full bg-[#F4C84A] shadow-[0_0_0_8px_rgba(244,200,74,.12)]"></div>

        <div class="relative z-10 grid gap-8 lg:grid-cols-[minmax(0,1fr)_250px] lg:items-end">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[.19em] text-[#F4D77A]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#F4C84A]"></span>
                    Dashboard Galeri Sekolah
                </span>
                <p class="mt-6 text-sm font-medium text-white/70">Selamat datang kembali,</p>
                <h2 class="mt-1 break-words text-3xl font-black leading-tight tracking-tight sm:text-4xl">{{ $user->name }}</h2>
                <p class="mt-4 max-w-xl text-sm leading-7 text-white/75 sm:text-base">
                    Semua kebutuhan dokumentasi sekolah dimulai dari sini. Pilih menu kerja sesuai akses akun Anda dan lanjutkan kegiatan dengan mudah.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2 text-xs font-semibold text-white/90">
                        <svg class="h-3.5 w-3.5 text-[#F4D77A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 21a8 8 0 0 1 16 0"/></svg>
                        {{ '@'.$user->username }}
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#F4C84A]/25 bg-[#F4C84A]/10 px-3 py-2 text-xs font-semibold text-[#F9E7A4]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F4C84A]"></span>
                        {{ $user->account_status === 'active' ? 'Akun aktif' : \Illuminate\Support\Str::headline($user->account_status) }}
                    </span>
                </div>
            </div>

            <div class="relative rounded-2xl border border-white/15 bg-white/[.08] p-5 backdrop-blur-sm">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F4C84A] text-lg font-black text-[#143E2A]">{{ $dashboardInitial }}</span>
                    <span class="min-w-0">
                        <span class="block text-[10px] font-extrabold uppercase tracking-[.18em] text-white/55">Akun Anda</span>
                        <span class="mt-1 block truncate text-sm font-bold text-white">{{ $user->name }}</span>
                    </span>
                </div>
                <div class="mt-5 border-t border-white/10 pt-4">
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-white/50">Peran akses</p>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @forelse ($dashboardRoles as $role)
                            <span class="rounded-lg bg-white/10 px-2.5 py-1.5 text-[11px] font-bold text-[#F4D77A]">{{ $role }}</span>
                        @empty
                            <span class="text-xs text-white/60">Role belum ditetapkan</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-transparent via-[#F4C84A] to-transparent opacity-80"></div>
    </section>

    <section>
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[.2em] text-[#1F5C3D]">Navigasi cepat</p>
                <h2 class="mt-1.5 text-xl font-black tracking-tight text-[#342F29] sm:text-2xl">Apa yang ingin Anda kerjakan?</h2>
                <p class="mt-1.5 text-sm text-[#817D72]">Pilih area kerja yang tersedia untuk akun Anda.</p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @if ($canSeeEvents)
                <a href="{{ route('events.index') }}" class="group app-main-card rounded-2xl p-5 transition duration-200 hover:-translate-y-1 hover:border-[#BFD5C5] hover:shadow-[0_14px_30px_rgba(20,62,42,.08)] sm:p-6">
                    <div class="flex items-start justify-between gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E7F4ED] text-[#1F5C3D]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="17" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/><path stroke-linecap="round" stroke-linejoin="round" d="m8 15 2 2 5-5"/></svg>
                        </span>
                        <span class="text-lg text-[#B6B0A4] transition group-hover:translate-x-1 group-hover:text-[#1F5C3D]">→</span>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-[#342F29]">Kegiatan Sekolah</h3>
                    <p class="mt-2 min-h-12 text-sm leading-6 text-[#817D72]">Lihat kegiatan yang Anda kelola atau yang ditugaskan kepada akun Anda.</p>
                    <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-[#1F5C3D]">Buka kegiatan <span aria-hidden="true">↗</span></span>
                </a>
            @endif

            @can('users.view')
                <a href="{{ route('admin.accounts.index') }}" class="group app-main-card rounded-2xl p-5 transition duration-200 hover:-translate-y-1 hover:border-[#BFD5C5] hover:shadow-[0_14px_30px_rgba(20,62,42,.08)] sm:p-6">
                    <div class="flex items-start justify-between gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F8F0D8] text-[#80631B]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M20 8v6m3-3h-6"/></svg>
                        </span>
                        <span class="text-lg text-[#B6B0A4] transition group-hover:translate-x-1 group-hover:text-[#1F5C3D]">→</span>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-[#342F29]">Manajemen Akun</h3>
                    <p class="mt-2 min-h-12 text-sm leading-6 text-[#817D72]">Kelola akun pengguna, aktivasi, serta verifikasi identitas sesuai kewenangan.</p>
                    <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-[#1F5C3D]">Kelola akun <span aria-hidden="true">↗</span></span>
                </a>
            @endcan

            <a href="{{ route('profile.edit') }}" class="group app-main-card rounded-2xl p-5 transition duration-200 hover:-translate-y-1 hover:border-[#BFD5C5] hover:shadow-[0_14px_30px_rgba(20,62,42,.08)] sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F4EAE2] text-[#985438]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/></svg>
                    </span>
                    <span class="text-lg text-[#B6B0A4] transition group-hover:translate-x-1 group-hover:text-[#1F5C3D]">→</span>
                </div>
                <h3 class="mt-5 text-base font-extrabold text-[#342F29]">Profil Saya</h3>
                <p class="mt-2 min-h-12 text-sm leading-6 text-[#817D72]">Perbarui nama profil dan lihat identitas serta informasi akses akun Anda.</p>
                <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-[#1F5C3D]">Atur profil <span aria-hidden="true">↗</span></span>
            </a>

            @if (config('events.enabled'))
                <a href="{{ route('public.gallery.index') }}" class="group app-main-card rounded-2xl p-5 transition duration-200 hover:-translate-y-1 hover:border-[#BFD5C5] hover:shadow-[0_14px_30px_rgba(20,62,42,.08)] sm:p-6">
                    <div class="flex items-start justify-between gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#E7F4ED] text-[#1F5C3D]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/></svg>
                        </span>
                        <span class="text-lg text-[#B6B0A4] transition group-hover:translate-x-1 group-hover:text-[#1F5C3D]">→</span>
                    </div>
                    <h3 class="mt-5 text-base font-extrabold text-[#342F29]">Galeri Publik</h3>
                    <p class="mt-2 min-h-12 text-sm leading-6 text-[#817D72]">Lihat dokumentasi kegiatan yang sudah dipublikasikan untuk pengunjung sekolah.</p>
                    <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-[#1F5C3D]">Lihat galeri <span aria-hidden="true">↗</span></span>
                </a>
            @endif
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-[1.15fr_.85fr]">
        <div class="rounded-2xl border border-[#E8E5DC] bg-white p-5 sm:p-6">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F8F0D8] text-[#80631B]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 3 8l9 5 9-5-9-5ZM3 12l9 5 9-5M3 16l9 5 9-5"/></svg>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-[#342F29]">Alur kerja dokumentasi</h2>
                    <p class="mt-0.5 text-xs text-[#8D877B]">Panduan singkat menggunakan Galeri Sekolah.</p>
                </div>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <div class="border-l-2 border-[#F4C84A] pl-3">
                    <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#9A7A25]">01 · Kegiatan</p>
                    <p class="mt-1.5 text-xs leading-5 text-[#6F6A60]">Buka kegiatan yang tersedia untuk akun Anda.</p>
                </div>
                <div class="border-l-2 border-[#B8CFBE] pl-3">
                    <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#1F5C3D]">02 · Album</p>
                    <p class="mt-1.5 text-xs leading-5 text-[#6F6A60]">Pilih atau kelola album sesuai penugasan.</p>
                </div>
                <div class="border-l-2 border-[#D9B6A0] pl-3">
                    <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#985438]">03 · Dokumentasi</p>
                    <p class="mt-1.5 text-xs leading-5 text-[#6F6A60]">Unggah foto atau video untuk diproses sistem.</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-[#D9E5D9] bg-[#EDF5EE] p-5 sm:p-6">
            <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#1F5C3D]">Informasi akun</p>
            <div class="mt-4 space-y-3">
                <div class="flex items-center justify-between gap-3 border-b border-[#D9E5D9] pb-3">
                    <span class="text-xs font-medium text-[#6F796E]">Username</span>
                    <span class="break-all text-right text-xs font-bold text-[#284A34]">{{ $user->username }}</span>
                </div>
                <div class="flex items-center justify-between gap-3 border-b border-[#D9E5D9] pb-3">
                    <span class="text-xs font-medium text-[#6F796E]">Status</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1 text-[11px] font-bold text-[#1F5C3D]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#1F5C3D]"></span>
                        {{ $user->account_status === 'active' ? 'Aktif' : \Illuminate\Support\Str::headline($user->account_status) }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <span class="pt-1 text-xs font-medium text-[#6F796E]">Role</span>
                    <div class="flex max-w-[70%] flex-wrap justify-end gap-1.5">
                        @forelse ($dashboardRoles as $role)
                            <span class="rounded-full bg-white px-2.5 py-1 text-[10px] font-bold text-[#1F5C3D]">{{ $role }}</span>
                        @empty
                            <span class="text-xs text-[#6F796E]">Belum ada role</span>
                        @endforelse
                    </div>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold text-[#1F5C3D] hover:text-[#143E2A]">
                Lihat detail profil <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>
</div>
@endsection
