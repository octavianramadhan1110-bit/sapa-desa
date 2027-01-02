@extends('layouts.public')

@section('title', 'Profil & Demografi · ' . ($settings['village_name'] ?? 'Desa Cendana Asri'))

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
                    {{ $settings['village_name'] ?? 'Desa Cendana Asri' }}
                </h1>
                @if (!empty($settings['address']))
                    <p class="mt-1.5 text-[15px] text-[var(--muted)]">{{ $settings['address'] }}</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <x-button variant="secondary" :href="route('officials')">Perangkat Desa</x-button>
                <x-button variant="secondary" :href="route('apbdes')">APBDes</x-button>
            </div>
        </div>

        {{-- Pita Metrik 1 Baris yang Tegas --}}
        <dl class="mt-8 grid grid-cols-2 gap-6 border-y border-[var(--line)] py-6 lg:grid-cols-4">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Penduduk</dt>
                <dd class="mt-1 text-2xl font-bold text-[var(--ink)]">{{ $settings['total_population'] ?? '-' }} <span class="text-sm font-normal text-[var(--muted)]">jiwa</span></dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Kepala Keluarga</dt>
                <dd class="mt-1 text-2xl font-bold text-[var(--ink)]">{{ $settings['total_families'] ?? '-' }} <span class="text-sm font-normal text-[var(--muted)]">KK</span></dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Wilayah RW</dt>
                <dd class="mt-1 text-2xl font-bold text-[var(--ink)]">{{ $settings['total_rw'] ?? '-' }} <span class="text-sm font-normal text-[var(--muted)]">RW</span></dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Dusun</dt>
                <dd class="mt-1 text-2xl font-bold text-[var(--ink)]">{{ $settings['total_hamlets'] ?? '-' }} <span class="text-sm font-normal text-[var(--muted)]">dusun</span></dd>
            </div>
        </dl>

        <div class="mt-10 grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 class="text-xl font-bold tracking-tight text-[var(--ink)]">Sejarah Singkat</h2>
                <div class="mt-3 whitespace-pre-line text-[15px] leading-relaxed text-[var(--muted)]">
                    {{ $settings['history'] ?? 'Belum ada data sejarah desa.' }}
                </div>
            </div>

            <div class="space-y-4 lg:col-span-5">
                <x-card tone="gold">
                    <h2 class="text-base font-bold text-[var(--ink)]">Visi Desa</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--ink)]">
                        {{ $settings['vision'] ?? 'Belum ada data visi desa.' }}
                    </p>
                </x-card>

                <x-card tone="mist">
                    <h2 class="text-base font-bold text-[var(--ink)]">Misi Desa</h2>
                    <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[var(--muted)]">
                        {{ $settings['mission'] ?? 'Belum ada data misi desa.' }}
                    </div>
                </x-card>
            </div>
        </div>
    </div>
@endsection
