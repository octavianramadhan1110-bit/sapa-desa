@extends('layouts.public')

@section('title', ($settings['village_name'] ?? 'Desa Cendana Asri') . ' · sapadesa.')

@section('content')
    @php
        $villageName = $settings['village_name'] ?? 'Desa Cendana Asri';
        $ambulanceStatus = $settings['ambulance_status'] ?? 'siaga';
        $ambulanceLabel = match ($ambulanceStatus) {
            'siaga' => 'Siaga 24 Jam',
            'bertugas' => 'Sedang Bertugas',
            default => 'Tidak Tersedia',
        };
        $emergencyPhone = $settings['emergency_phone'] ?? '';

        $heroPhotoUrl = is_file(public_path('images/hero.jpg'))
            ? asset('images/hero.jpg')
            : (!empty($settings['hero_image_path']) && is_file(public_path('storage/' . $settings['hero_image_path']))
                ? asset('storage/' . $settings['hero_image_path'])
                : null);

        $visibleGalleries = $latestGalleries
            ->filter(fn ($g) => !empty($g->image_path) && is_file(public_path('storage/' . $g->image_path)))
            ->values();
    @endphp

    {{-- Hero Full-Width + 4 Strip Aksi Gelap --}}
    <section class="relative overflow-hidden bg-[var(--ink)] text-white">
        <svg aria-hidden="true" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" class="absolute inset-0 h-full w-full">
            <rect width="1200" height="600" fill="#BFE0E6"/>
            <circle cx="930" cy="140" r="55" fill="#F8DC8A"/>
            <path d="M150 420L470 110L640 270L800 160L1150 420Z" fill="#7FA8A0"/>
            <path d="M0 340Q300 250 650 340T1200 300V600H0Z" fill="#6E9F64"/>
            <path d="M0 420Q350 340 700 430T1200 400V600H0Z" fill="#A5C466"/>
            <path d="M0 500Q400 430 800 510T1200 480V600H0Z" fill="#4F8450"/>
        </svg>

        @if ($heroPhotoUrl)
            <img
                src="{{ $heroPhotoUrl }}"
                alt="Suasana {{ $villageName }}"
                width="1600"
                height="560"
                fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover"
            >
        @endif

        <div class="absolute inset-0 bg-gradient-to-r from-[#1F1F1F]/90 via-[#1F1F1F]/70 to-[#1F1F1F]/30" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-[1200px] px-5 pt-14 pb-10 sm:pt-20 sm:pb-12">
                <div class="max-w-xl">
                    <p class="text-sm font-semibold text-[var(--gold)]">
                        {{ $villageName }} · Kecamatan Mandiri
                    </p>
                    <h1 class="mt-2 text-[30px] font-bold leading-[1.15] tracking-tight text-white sm:text-[38px] lg:text-[42px]">
                        Ada masalah di desa? Lapor di sini.
                    </h1>
                    @if (!empty($settings['hero_subtitle']))
                        <p class="mt-3 text-[15px] leading-relaxed text-white/85 sm:text-base">
                            {{ $settings['hero_subtitle'] }}
                        </p>
                    @endif

                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        <x-button variant="gold" :href="route('complaints.index')">
                            Lapor Masalah
                        </x-button>
                        <x-button variant="glass" :href="route('posts.index')">
                            Lihat Info Desa
                        </x-button>
                    </div>
                </div>

                {{-- 4 Strip Aksi Gelap di Bawah Hero --}}
                <div class="mt-10 grid grid-cols-1 divide-y divide-white/15 rounded-2xl bg-[#1F1F1F]/85 sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                    <a href="{{ route('ambulance.index') }}" class="flex items-center gap-3.5 px-5 py-4 transition hover:bg-white/5">
                        <span class="text-lg font-bold text-[var(--gold)]">01</span>
                        <div>
                            <p class="text-sm font-semibold text-white">Ambulans Desa</p>
                            <p class="text-xs text-white/75">{{ $ambulanceLabel }}{{ $emergencyPhone ? ' · ' . $emergencyPhone : '' }}</p>
                        </div>
                    </a>

                    <a href="{{ route('complaints.index') }}" class="flex items-center gap-3.5 px-5 py-4 transition hover:bg-white/5">
                        <span class="text-lg font-bold text-[var(--gold)]">02</span>
                        <div>
                            <p class="text-sm font-semibold text-white">Aduan Warga</p>
                            <p class="text-xs text-white/75">Laporkan kerusakan & darurat</p>
                        </div>
                    </a>

                    <a href="{{ route('posts.index') }}" class="flex items-center gap-3.5 px-5 py-4 transition hover:bg-white/5">
                        <span class="text-lg font-bold text-[var(--gold)]">03</span>
                        <div>
                            <p class="text-sm font-semibold text-white">Jadwal BLT</p>
                            <p class="text-xs text-white/75">Cek sesi RW & info bansos</p>
                        </div>
                    </a>

                    <a href="{{ route('letters.index') }}" class="flex items-center gap-3.5 px-5 py-4 transition hover:bg-white/5">
                        <span class="text-lg font-bold text-[var(--gold)]">04</span>
                        <div>
                            <p class="text-sm font-semibold text-white">Surat Pengantar</p>
                            <p class="text-xs text-white/75">Ajukan tanpa bolak-balik</p>
                        </div>
                    </a>
                </div>
            </div>
    </section>

    {{-- Kabar Terbaru --}}
    <section class="bg-white py-12">
        <div class="mx-auto max-w-[1200px] px-5">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[var(--ink)]">Kabar Terbaru</h2>
                    <p class="mt-1 text-[15px] text-[var(--muted)]">
                        Pengumuman resmi, jadwal penyaluran bantuan, dan agenda {{ $villageName }}.
                    </p>
                </div>
                <x-button variant="secondary" :href="route('posts.index')">
                    Semua Informasi
                </x-button>
            </div>

            @if ($latestPosts->isNotEmpty())
                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach ($latestPosts as $post)
                        @php
                            $thumb = $post->thumbnail_path && is_file(public_path('storage/' . $post->thumbnail_path))
                                ? asset('storage/' . $post->thumbnail_path)
                                : $heroPhotoUrl;
                        @endphp
                        <x-post-card
                            :image="$thumb"
                            :alt="$post->title"
                            :meta="($post->category->name ?? 'Informasi') . ' · ' . $post->created_at?->format('d M Y')"
                            :title="$post->title"
                            :excerpt="\Illuminate\Support\Str::limit($post->excerpt, 100)"
                            :href="route('posts.show', $post->slug)"
                        />
                    @endforeach
                </div>
            @else
                <div class="mt-6">
                    <x-empty-state title="Belum ada kabar terbaru" description="Informasi dan agenda desa akan tampil di sini setelah diterbitkan." />
                </div>
            @endif
        </div>
    </section>

    {{-- Tentang Desa --}}
    <section class="border-y border-[var(--line)] bg-[var(--surface-alt)] py-12">
        <div class="mx-auto max-w-[1200px] px-5">
            <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[var(--ink)]">
                        Mengenal {{ $villageName }}
                    </h2>
                    @if (!empty($settings['history']))
                        <p class="mt-3 text-[15px] leading-relaxed text-[var(--muted)]">
                            {{ \Illuminate\Support\Str::limit($settings['history'], 240) }}
                        </p>
                    @endif
                    <div class="mt-5 flex flex-wrap gap-2.5">
                        <x-button variant="primary" :href="route('profile')">
                            Profil Desa
                        </x-button>
                        <x-button variant="secondary" :href="route('apbdes')">
                            Transparansi APBDes
                        </x-button>
                    </div>
                </div>

                @if ($heroPhotoUrl || $visibleGalleries->isNotEmpty())
                    <div class="aspect-[4/3] overflow-hidden rounded-2xl border border-[var(--line)] bg-white">
                        <img
                            src="{{ $visibleGalleries->first() ? asset('storage/' . $visibleGalleries->first()->image_path) : $heroPhotoUrl }}"
                            alt="Potret {{ $villageName }}"
                            width="640"
                            height="480"
                            class="h-full w-full object-cover"
                        >
                    </div>
                @else
                    <div class="rounded-2xl border border-[var(--line)] bg-white p-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">Visi Desa</p>
                        @if (!empty($settings['vision']))
                            <p class="mt-2 text-lg font-semibold leading-snug text-[var(--ink)]">{{ $settings['vision'] }}</p>
                        @endif
                        @if (!empty($settings['address']))
                            <p class="mt-3 text-sm text-[var(--muted)]">{{ $settings['address'] }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- UMKM Warga --}}
    @if ($featuredUmkms->isNotEmpty())
        <section class="bg-white py-12">
            <div class="mx-auto max-w-[1200px] px-5">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-[var(--ink)]">UMKM Warga</h2>
                        <p class="mt-1 text-[15px] text-[var(--muted)]">Produk dan jasa usaha mikro warga desa.</p>
                    </div>
                    <x-button variant="secondary" :href="route('umkms.index')">
                        Semua UMKM
                    </x-button>
                </div>

                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach ($featuredUmkms as $umkm)
                        <x-card tone="surface" padding="p-0 overflow-hidden flex flex-col justify-between">
                            <div>
                                @if ($umkm->photo_path && is_file(public_path('storage/' . $umkm->photo_path)))
                                    <div class="aspect-[4/3] w-full overflow-hidden bg-[var(--surface-alt)]">
                                        <img src="{{ asset('storage/' . $umkm->photo_path) }}" alt="{{ $umkm->business_name }}" width="640" height="480" class="h-full w-full object-cover">
                                    </div>
                                @endif
                                <div class="p-5 pb-0">
                                    <small class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">{{ $umkm->category->name ?? 'UMKM' }}</small>
                                    <h3 class="mt-1.5 text-lg font-semibold text-[var(--ink)]">{{ $umkm->business_name }}</h3>
                                    <p class="mt-1 text-sm text-[var(--muted)]">{{ $umkm->owner_name }} · {{ $umkm->dusun_address }}</p>
                                    <p class="mt-2.5 text-base font-bold text-[var(--ink)]">{{ $umkm->price_range }}</p>
                                </div>
                            </div>
                            <div class="p-5 pt-4">
                                <x-button
                                    variant="primary"
                                    :href="'https://wa.me/' . preg_replace('/[^0-9]/', '', $umkm->whatsapp_number)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Hubungi via WhatsApp
                                </x-button>
                            </div>
                        </x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Galeri --}}
    <section class="border-t border-[var(--line)] bg-white py-12">
        <div class="mx-auto max-w-[1200px] px-5">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[var(--ink)]">Galeri & Bukti Pengerjaan</h2>
                    <p class="mt-1 text-[15px] text-[var(--muted)]">Dokumentasi kegiatan desa dan pembangunan.</p>
                </div>
                <x-button variant="secondary" :href="route('galleries.index')">
                    Lihat Galeri
                </x-button>
            </div>

            @if ($visibleGalleries->isNotEmpty())
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($visibleGalleries as $gallery)
                        <x-post-card
                            :image="asset('storage/' . $gallery->image_path)"
                            :alt="$gallery->title"
                            :meta="$gallery->category->name ?? 'Galeri'"
                            :title="$gallery->title"
                            :href="route('galleries.index')"
                        />
                    @endforeach
                </div>
            @else
                <div class="mt-6">
                    <x-empty-state title="Belum ada foto galeri yang terunggah" description="Foto kegiatan desa dan bukti pengerjaan akan tampil di sini setelah file gambar diunggah." />
                </div>
            @endif
        </div>
    </section>

    {{-- Opsi 3A: Pita Gelap Ajakan Daftar Akun Warga (Tampil Khusus Tamu) --}}
    @if (!session()->has('user_id'))
        <section class="mx-auto max-w-[1200px] px-5 pt-10">
            <div class="flex flex-col items-start justify-between gap-6 rounded-2xl bg-[var(--ink)] p-7 text-white sm:p-10 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[var(--gold)]">Layanan Mandiri Warga</p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-white">
                        Belum punya akun warga? Daftar sekali untuk urus surat & pantau aduan dari HP.
                    </h2>
                    <p class="mt-2 text-sm text-white/75">
                        Gratis, cepat, dan seluruh status permohonan Anda tercatat rapi di halaman Aktivitas Saya.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <x-button variant="gold" :href="route('register')">
                        Daftar Akun Warga
                    </x-button>
                    <x-button variant="glass" :href="route('login')">
                        Masuk
                    </x-button>
                </div>
            </div>
        </section>
    @endif
@endsection
