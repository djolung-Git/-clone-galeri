@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-kicker', 'Ruang kerja')
@section('page-description', 'Ringkasan akun dan akses Galeri Sekolah.')

@section('content')
@php
    $dashboardRoles = $user->getRoleNames()->map(
        fn ($role) => \Illuminate\Support\Str::headline($role)
    );
    $canSeeEvents = config('events.enabled')
        && ($user->can('events.create') || $user->hasAnyRole(['teacher', 'student']));
@endphp

<div class="space-y-7">
    <section class="app-main-card rounded-xl p-5 sm:p-6">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div class="min-w-0">
                <p class="text-xs text-[#777C75]">Selamat datang kembali,</p>
                <h2 class="mt-1 break-words text-2xl font-semibold tracking-tight text-[#292D29]">{{ $user->name }}</h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-[#777C75]">
                    Gunakan menu di bawah untuk melanjutkan pekerjaan dokumentasi sekolah sesuai akses akun Anda.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-md border border-[#E7E8E2] bg-[#FAFAF8] px-3 py-2 text-xs text-[#626860]">
                    {{ '@'.$user->username }}
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-md border border-[#DCE7DD] bg-[#F3F7F2] px-3 py-2 text-xs font-medium text-[#315B43]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#5D8868]"></span>
                    {{ $user->account_status === 'active' ? 'Aktif' : \Illuminate\Support\Str::headline($user->account_status) }}
                </span>
            </div>
        </div>
    </section>

    <section>
        <div class="mb-3">
            <h2 class="text-base font-semibold text-[#303630]">Menu kerja</h2>
            <p class="mt-1 text-xs text-[#858A82]">Menu yang tersedia mengikuti hak akses akun Anda.</p>
        </div>

        <div class="overflow-hidden rounded-xl border border-[#E7E8E2] bg-white">
            @if ($canSeeEvents)
                <a href="{{ route('events.index') }}" class="group flex items-center gap-4 border-b border-[#ECEDE8] px-4 py-4 transition hover:bg-[#FAFBF9] sm:px-5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F1F4F0] text-[#486A50]">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="17" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-semibold text-[#363B35]">Kegiatan sekolah</span>
                        <span class="mt-1 block text-xs text-[#858A82]">Lihat kegiatan yang Anda kelola atau yang ditugaskan kepada akun Anda.</span>
                    </span>
                    <span class="text-sm text-[#A3A79F] transition group-hover:translate-x-0.5 group-hover:text-[#315B43]">→</span>
                </a>
            @endif

            @can('users.view')
                <a href="{{ route('admin.accounts.index') }}" class="group flex items-center gap-4 border-b border-[#ECEDE8] px-4 py-4 transition hover:bg-[#FAFBF9] sm:px-5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F6F3E9] text-[#8A7440]">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M20 8v6m3-3h-6"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-semibold text-[#363B35]">Manajemen akun</span>
                        <span class="mt-1 block text-xs text-[#858A82]">Kelola akun, aktivasi, dan verifikasi identitas sesuai kewenangan.</span>
                    </span>
                    <span class="text-sm text-[#A3A79F] transition group-hover:translate-x-0.5 group-hover:text-[#315B43]">→</span>
                </a>
            @endcan

            <a href="{{ route('profile.edit') }}" class="group flex items-center gap-4 border-b border-[#ECEDE8] px-4 py-4 transition hover:bg-[#FAFBF9] sm:px-5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F5F1ED] text-[#8A684F]">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0 1 16 0"/></svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-[#363B35]">Profil saya</span>
                    <span class="mt-1 block text-xs text-[#858A82]">Perbarui nama dan lihat informasi akun Anda.</span>
                </span>
                <span class="text-sm text-[#A3A79F] transition group-hover:translate-x-0.5 group-hover:text-[#315B43]">→</span>
            </a>

            @if (config('events.enabled'))
                <a href="{{ route('public.gallery.index') }}" class="group flex items-center gap-4 px-4 py-4 transition hover:bg-[#FAFBF9] sm:px-5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F1F4F0] text-[#486A50]">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 21"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-semibold text-[#363B35]">Galeri publik</span>
                        <span class="mt-1 block text-xs text-[#858A82]">Lihat dokumentasi yang sudah dipublikasikan.</span>
                    </span>
                    <span class="text-sm text-[#A3A79F] transition group-hover:translate-x-0.5 group-hover:text-[#315B43]">→</span>
                </a>
            @endif
        </div>
    </section>

    <section class="grid gap-5 lg:grid-cols-[1.15fr_.85fr]">
        <div class="app-main-card rounded-xl p-5">
            <h2 class="text-sm font-semibold text-[#363B35]">Alur kerja dokumentasi</h2>
            <p class="mt-1 text-xs text-[#858A82]">Ringkasan penggunaan Galeri Sekolah.</p>
            <ol class="mt-5 grid gap-4 sm:grid-cols-3">
                <li class="border-l-2 border-[#D7DED5] pl-3">
                    <p class="text-xs font-semibold text-[#315B43]">01 · Kegiatan</p>
                    <p class="mt-1.5 text-xs leading-5 text-[#777C75]">Buka kegiatan yang tersedia untuk akun Anda.</p>
                </li>
                <li class="border-l-2 border-[#D7DED5] pl-3">
                    <p class="text-xs font-semibold text-[#315B43]">02 · Album</p>
                    <p class="mt-1.5 text-xs leading-5 text-[#777C75]">Pilih atau kelola album sesuai penugasan.</p>
                </li>
                <li class="border-l-2 border-[#D7DED5] pl-3">
                    <p class="text-xs font-semibold text-[#315B43]">03 · Dokumentasi</p>
                    <p class="mt-1.5 text-xs leading-5 text-[#777C75]">Unggah foto atau video untuk diproses sistem.</p>
                </li>
            </ol>
        </div>

        <div class="app-main-card rounded-xl p-5">
            <h2 class="text-sm font-semibold text-[#363B35]">Informasi akun</h2>
            <dl class="mt-4 space-y-3">
                <div class="flex items-start justify-between gap-4 border-b border-[#ECEDE8] pb-3">
                    <dt class="text-xs text-[#858A82]">Username</dt>
                    <dd class="break-all text-right text-xs font-medium text-[#4B514A]">{{ $user->username }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-[#ECEDE8] pb-3">
                    <dt class="text-xs text-[#858A82]">Status akun</dt>
                    <dd class="text-xs font-medium text-[#315B43]">{{ $user->account_status === 'active' ? 'Aktif' : \Illuminate\Support\Str::headline($user->account_status) }}</dd>
                </div>
                <div class="flex items-start justify-between gap-4">
                    <dt class="pt-0.5 text-xs text-[#858A82]">Peran</dt>
                    <dd class="flex max-w-[70%] flex-wrap justify-end gap-x-2 gap-y-1 text-right text-xs text-[#4B514A]">
                        @forelse ($dashboardRoles as $role)
                            <span>{{ $role }}</span>
                        @empty
                            <span class="text-[#858A82]">Belum ada role</span>
                        @endforelse
                    </dd>
                </div>
            </dl>
            <a href="{{ route('profile.edit') }}" class="app-link mt-4 inline-flex text-xs font-semibold">Lihat profil <span class="ml-1">→</span></a>
        </div>
    </section>
</div>
@endsection
