@extends('layouts.public')

@section('title', 'Panel Admin · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[var(--line)] pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">Panel Admin Desa</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
                    Selamat Datang, {{ $user->name }}
                </h1>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-button type="submit" variant="danger">Keluar</x-button>
            </form>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <x-tile tone="mist" eyebrow="Surat Menunggu" :title="$stats['pending_letters']" />
            <x-tile tone="dark" eyebrow="Aduan Darurat" :title="$stats['emergency_complaints']" />
            <x-tile tone="mist" eyebrow="Ambulans Aktif" :title="$stats['active_ambulances']" />
            <x-tile tone="mist" eyebrow="UMKM Terbit" :title="$stats['published_umkms']" />
            <x-tile tone="gold" eyebrow="Info Terbit" :title="$stats['published_posts']" />
        </div>

        <x-card tone="mist" class="mt-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-[var(--ink)]">Status Ambulans Desa Saat Ini</p>
                    <p class="mt-1 text-xs text-[var(--muted)]">Kontrol penuh tindak lanjut layanan dan CRUD konten akan dibangun pada Fase 5 & Fase 6.</p>
                </div>
                <x-status-badge :status="$ambulanceStatus" />
            </div>
        </x-card>
    </div>
@endsection
