@extends('layouts.public')

@section('title', ($settings['village_name'] ?? 'Desa Cendana Asri') . ' — SAPA DESA')

@section('content')
    @php
        $ambulanceStatus = $settings['ambulance_status'] ?? 'siaga';
        $ambulanceMeta = match ($ambulanceStatus) {
            'siaga' => ['label' => 'Siaga', 'classes' => 'border-green-200 bg-green-50 text-green-700'],
            'bertugas' => ['label' => 'Sedang Bertugas', 'classes' => 'border-amber-200 bg-amber-50 text-amber-700'],
            default => ['label' => 'Tidak Tersedia', 'classes' => 'border-red-200 bg-red-50 text-red-600'],
        };
    @endphp

    {{-- Split Hero Dinamis --}}
    <section class="border-b border-line bg-surface">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-16">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-brand-tint px-3 py-1 text-xs font-semibold text-brand">
                    Portal Resmi {{ $settings['village_name'] ?? 'Desa Cendana Asri' }}
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-civic sm:text-4xl lg:text-5xl">
                    {{ $settings['hero_headline'] ?? 'Pelayanan Publik Desa yang Cepat, Terbuka, dan Terpercaya.' }}
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-muted">
                    {{ $settings['hero_subtitle'] ?? 'Akses informasi bansos, transparansi APBDes, pengajuan surat pengantar online, aduan warga, dan layanan ambulans desa dalam satu portal terpadu.' }}
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ url('/layanan-surat') }}" class="rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover">
                        Ajukan Surat Online
                    </a>
                    <a href="{{ url('/aduan') }}" class="rounded-lg border border-line bg-surface px-5 py-2.5 text-sm font-semibold text-civic transition hover:bg-slate-50">
                        Sampaikan Aduan
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-xl border border-line bg-canvas">
                    @if (!empty($settings['hero_image_path']))
                        <img src="{{ asset('storage/' . $settings['hero_image_path']) }}" alt="Balai {{ $settings['village_name'] ?? 'Desa Cendana Asri' }}" class="h-72 w-full object-cover sm:h-80">
                    @else
                        <div class="flex h-72 flex-col items-center justify-center bg-civic p-8 text-center text-white sm:h-80">
                            <p class="font-mono text-xs uppercase tracking-widest text-emerald-400">Pemerintah Desa</p>
                            <p class="mt-2 text-xl font-bold tracking-tight">{{ $settings['village_name'] ?? 'Desa Cendana Asri' }}</p>
                            <p class="mt-2 text-xs text-slate-300">{{ $settings['address'] ?? 'Kecamatan Mandiri' }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 4-Card Bento Grid --}}
    <section class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Kartu 1: Status Ambulans --}}
            <div class="rounded-xl border border-line bg-surface p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">Ambulans Desa</span>
                    <span class="rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $ambulanceMeta['classes'] }}">
                        {{ $ambulanceMeta['label'] }}
                    </span>
                </div>
                <p class="mt-3 font-mono text-lg font-semibold text-civic">
                    {{ $settings['emergency_phone'] ?? '0811-2345-6789' }}
                </p>
                <p class="mt-1 text-xs text-muted">Petugas: {{ $settings['driver_name'] ?? 'Tim Siaga' }}</p>
                <a href="{{ url('/ambulans') }}" class="mt-4 inline-block text-xs font-semibold text-brand hover:text-brand-hover">
                    Lihat Jalur Darurat &rarr;
                </a>
            </div>

            {{-- Kartu 2: Ringkasan APBDes --}}
            <div class="rounded-xl border border-line bg-surface p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-muted">APBDes {{ $latestYear }}</span>
                    <span class="font-mono text-xs font-semibold text-brand">{{ $budgetPercent }}%</span>
                </div>
                <p class="mt-3 font-mono text-lg font-semibold text-civic">
                    Rp {{ number_format($totalExpenseRealized, 0, ',', '.') }}
                </p>
                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-brand" style="width: {{ min($budgetPercent, 100) }}%"></div>
                </div>
                <a href="{{ route('apbdes') }}" class="mt-4 inline-block text-xs font-semibold text-brand hover:text-brand-hover">
                    Rincian Transparansi &rarr;
                </a>
            </div>

            {{-- Kartu 3: Statistik Aduan --}}
            <div class="rounded-xl border border-line bg-surface p-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-muted">Aduan Warga</span>
                <p class="mt-3 font-mono text-2xl font-bold text-civic">
                    {{ $resolvedComplaints }}<span class="text-sm font-normal text-muted"> / {{ $totalComplaints }}</span>
                </p>
                <p class="mt-1 text-xs text-muted">Laporan selesai ditindaklanjuti</p>
                <a href="{{ url('/aduan') }}" class="mt-4 inline-block text-xs font-semibold text-brand hover:text-brand-hover">
                    Pantau Rekap Aduan &rarr;
                </a>
            </div>

            {{-- Kartu 4: Layanan Surat --}}
            <div class="rounded-xl border border-line bg-surface p-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-muted">Layanan Surat</span>
                <p class="mt-3 font-mono text-2xl font-bold text-civic">{{ $publishedServicesCount }}</p>
                <p class="mt-1 text-xs text-muted">Jenis surat pengantar tersedia online</p>
                <a href="{{ url('/layanan-surat') }}" class="mt-4 inline-block text-xs font-semibold text-brand hover:text-brand-hover">
                    Cek Persyaratan &rarr;
                </a>
            </div>
        </div>
    </section>

    {{-- 3 Kartu Info & Bansos Terbaru --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-civic sm:text-2xl">Info Bansos & Agenda Terbaru</h2>
                <p class="mt-1 text-sm text-muted">Pengumuman resmi desa, jadwal penyaluran, dan kegiatan warga.</p>
            </div>
            <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-brand hover:text-brand-hover">Semua Info &rarr;</a>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @forelse ($latestPosts as $post)
                <article class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface">
                    @if ($post->thumbnail_path)
                        <img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="{{ $post->title }}" class="h-44 w-full object-cover">
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 font-medium text-blue-700">
                                {{ $post->category->name ?? 'Informasi' }}
                            </span>
                            <span class="font-mono text-muted">{{ $post->created_at?->format('d M Y') }}</span>
                        </div>
                        <h3 class="mt-3 text-base font-bold tracking-tight text-civic">
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-brand">{{ $post->title }}</a>
                        </h3>
                        <p class="mt-2 flex-1 text-sm text-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 110) }}</p>
                        <a href="{{ route('posts.show', $post->slug) }}" class="mt-4 text-xs font-semibold text-brand hover:text-brand-hover">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface p-8 text-center text-sm text-muted">
                    Belum ada informasi atau agenda yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>

    {{-- 3 Kartu UMKM Unggulan --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-civic sm:text-2xl">Direktori UMKM Warga</h2>
                <p class="mt-1 text-sm text-muted">Dukung produk dan usaha lokal warga {{ $settings['village_name'] ?? 'Desa Cendana Asri' }}.</p>
            </div>
            <a href="{{ route('umkms.index') }}" class="text-sm font-semibold text-brand hover:text-brand-hover">Lihat Semua UMKM &rarr;</a>
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-3">
            @forelse ($featuredUmkms as $umkm)
                <div class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface">
                    @if ($umkm->photo_path)
                        <img src="{{ asset('storage/' . $umkm->photo_path) }}" alt="{{ $umkm->business_name }}" class="h-44 w-full object-cover">
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <span class="w-fit rounded-full border border-line bg-canvas px-2.5 py-0.5 text-xs font-medium text-muted">
                            {{ $umkm->category->name ?? 'UMKM' }}
                        </span>
                        <h3 class="mt-3 text-base font-bold tracking-tight text-civic">{{ $umkm->business_name }}</h3>
                        <p class="mt-1 text-xs text-muted">{{ $umkm->owner_name }} · {{ $umkm->dusun_address }}</p>
                        <p class="mt-2 font-mono text-sm font-semibold text-brand">{{ $umkm->price_range }}</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center justify-center rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-hover">
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface p-8 text-center text-sm text-muted">
                    Belum ada data UMKM warga yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>

    {{-- Cuplikan Galeri --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-civic sm:text-2xl">Galeri & Bukti Pengerjaan</h2>
                <p class="mt-1 text-sm text-muted">Dokumentasi kegiatan desa dan progres pembangunan.</p>
            </div>
            <a href="{{ route('galleries.index') }}" class="text-sm font-semibold text-brand hover:text-brand-hover">Lihat Galeri &rarr;</a>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($latestGalleries as $gallery)
                <a href="{{ route('galleries.index') }}" class="group overflow-hidden rounded-xl border border-line bg-surface">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="h-44 w-full object-cover transition duration-300 group-hover:scale-105">
                    <div class="p-3.5">
                        <p class="text-[11px] font-semibold text-brand">{{ $gallery->category->name ?? 'Galeri' }}</p>
                        <p class="mt-0.5 truncate text-sm font-semibold text-civic">{{ $gallery->title }}</p>
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface p-8 text-center text-sm text-muted">
                    Belum ada foto galeri yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>
@endsection
