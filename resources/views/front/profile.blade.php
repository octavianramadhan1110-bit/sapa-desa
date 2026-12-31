@extends('layouts.public')

@section('title', 'Profil & Demografi — ' . ($settings['village_name'] ?? 'Desa Cendana Asri'))

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Profil Desa</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-civic sm:text-3xl">
                Tentang & Demografi {{ $settings['village_name'] ?? 'Desa Cendana Asri' }}
            </h1>
            <p class="mt-2 text-sm text-muted">{{ $settings['address'] ?? 'Kecamatan Mandiri' }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
        {{-- Statistik Demografi --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-line bg-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Jumlah Penduduk</p>
                <p class="mt-2 font-mono text-2xl font-bold text-civic">{{ $settings['total_population'] ?? '0' }}</p>
                <p class="mt-1 text-xs text-muted">Jiwa</p>
            </div>
            <div class="rounded-xl border border-line bg-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Kepala Keluarga</p>
                <p class="mt-2 font-mono text-2xl font-bold text-civic">{{ $settings['total_families'] ?? '0' }}</p>
                <p class="mt-1 text-xs text-muted">KK Terdata</p>
            </div>
            <div class="rounded-xl border border-line bg-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Jumlah RW</p>
                <p class="mt-2 font-mono text-2xl font-bold text-civic">{{ $settings['total_rw'] ?? '0' }}</p>
                <p class="mt-1 text-xs text-muted">Rukun Warga</p>
            </div>
            <div class="rounded-xl border border-line bg-surface p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Jumlah Dusun</p>
                <p class="mt-2 font-mono text-2xl font-bold text-civic">{{ $settings['total_hamlets'] ?? '0' }}</p>
                <p class="mt-1 text-xs text-muted">Wilayah Dusun</p>
            </div>
        </div>

        {{-- Sejarah & Visi Misi --}}
        <div class="mt-8 grid gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-line bg-surface p-6 lg:col-span-7">
                <h2 class="text-lg font-bold tracking-tight text-civic">Sejarah Singkat Desa</h2>
                <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-muted">
                    {{ $settings['history'] ?? 'Belum ada data sejarah desa.' }}
                </div>
            </div>

            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="text-lg font-bold tracking-tight text-civic">Visi Desa</h2>
                    <p class="mt-3 text-sm leading-relaxed text-muted">
                        {{ $settings['vision'] ?? 'Belum ada data visi desa.' }}
                    </p>
                </div>

                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="text-lg font-bold tracking-tight text-civic">Misi Desa</h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-muted">
                        {{ $settings['mission'] ?? 'Belum ada data misi desa.' }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
