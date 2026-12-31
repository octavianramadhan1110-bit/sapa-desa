<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($siteSettings['village_name'] ?? 'Desa Cendana Asri') . ' — SAPA DESA')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-civic antialiased flex flex-col">
    @php
        $villageName = $siteSettings['village_name'] ?? 'Desa Cendana Asri';
        $emergencyPhone = $siteSettings['emergency_phone'] ?? '0811-2345-6789';
        $ambulanceStatus = $siteSettings['ambulance_status'] ?? 'siaga';
        $ambulanceBadge = match ($ambulanceStatus) {
            'siaga' => ['label' => 'Siaga', 'classes' => 'border-green-200 bg-green-50 text-green-700', 'dot' => 'bg-green-600'],
            'bertugas' => ['label' => 'Sedang Bertugas', 'classes' => 'border-amber-200 bg-amber-50 text-amber-700', 'dot' => 'bg-amber-600'],
            default => ['label' => 'Tidak Tersedia', 'classes' => 'border-red-200 bg-red-50 text-red-600', 'dot' => 'bg-red-600'],
        };
    @endphp

    {{-- Top Utility Bar (Sticky) --}}
    <div class="sticky top-0 z-50 bg-civic text-white border-b border-slate-800">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <span class="text-slate-300 font-medium">Ambulans Desa:</span>
                <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 font-semibold {{ $ambulanceBadge['classes'] }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $ambulanceBadge['dot'] }}"></span>
                    {{ $ambulanceBadge['label'] }}
                </span>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-slate-300 sm:inline">Posko Darurat 24 Jam:</span>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $emergencyPhone) }}" class="font-mono font-semibold text-emerald-400 hover:text-emerald-300">
                    {{ $emergencyPhone }}
                </a>
            </div>
        </div>
    </div>

    {{-- Navbar Utama (4 Menu + 1 Tombol Akun) --}}
    <header class="sticky top-[37px] z-40 border-b border-line bg-surface/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand text-xs font-bold tracking-tight text-white">SD</span>
                <div>
                    <p class="text-sm font-bold tracking-tight text-civic">SAPA DESA</p>
                    <p class="text-[11px] text-muted">{{ $villageName }}</p>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <nav class="hidden items-center gap-1 lg:flex">
                <a href="{{ route('home') }}" class="rounded-lg px-3.5 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'bg-brand-tint text-brand' : 'text-civic hover:bg-slate-100' }}">
                    Beranda
                </a>

                {{-- Dropdown Profil Desa --}}
                <div class="group relative">
                    <button type="button" class="inline-flex items-center gap-1 rounded-lg px-3.5 py-2 text-sm font-medium {{ request()->routeIs('profile', 'officials', 'apbdes') ? 'bg-brand-tint text-brand' : 'text-civic hover:bg-slate-100' }}">
                        Profil Desa
                        <svg class="h-4 w-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="invisible absolute left-0 top-full w-56 pt-1 opacity-0 transition group-hover:visible group-hover:opacity-100">
                        <div class="rounded-lg border border-line bg-surface p-1.5 shadow-sm">
                            <a href="{{ route('profile') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Tentang & Demografi</a>
                            <a href="{{ route('officials') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Perangkat Desa</a>
                            <a href="{{ route('apbdes') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Transparansi APBDes</a>
                        </div>
                    </div>
                </div>

                {{-- Dropdown Layanan --}}
                <div class="group relative">
                    <button type="button" class="inline-flex items-center gap-1 rounded-lg px-3.5 py-2 text-sm font-medium text-civic hover:bg-slate-100">
                        Layanan
                        <svg class="h-4 w-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="invisible absolute left-0 top-full w-64 pt-1 opacity-0 transition group-hover:visible group-hover:opacity-100">
                        <div class="rounded-lg border border-line bg-surface p-1.5 shadow-sm">
                            <a href="{{ url('/layanan-surat') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Surat Pengantar & Persyaratan</a>
                            <a href="{{ url('/aduan') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Aduan Warga</a>
                            <a href="{{ url('/ambulans') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Ambulans Desa</a>
                        </div>
                    </div>
                </div>

                {{-- Dropdown Informasi --}}
                <div class="group relative">
                    <button type="button" class="inline-flex items-center gap-1 rounded-lg px-3.5 py-2 text-sm font-medium {{ request()->routeIs('posts.*', 'umkms.*', 'galleries.*') ? 'bg-brand-tint text-brand' : 'text-civic hover:bg-slate-100' }}">
                        Informasi
                        <svg class="h-4 w-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="invisible absolute left-0 top-full w-60 pt-1 opacity-0 transition group-hover:visible group-hover:opacity-100">
                        <div class="rounded-lg border border-line bg-surface p-1.5 shadow-sm">
                            <a href="{{ route('posts.index') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Info Bansos & Agenda</a>
                            <a href="{{ route('umkms.index') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Direktori UMKM Warga</a>
                            <a href="{{ route('galleries.index') }}" class="block rounded-md px-3 py-2 text-sm text-civic hover:bg-slate-50 hover:text-brand">Galeri & Bukti Pengerjaan</a>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="flex items-center gap-2">
                @if (session()->has('user_id'))
                    <a href="{{ session('user_role') === 'admin' ? url('/admin/dashboard') : url('/warga/aktivitas') }}" class="hidden rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover sm:inline-flex">
                        {{ session('user_role') === 'admin' ? 'Panel Admin' : 'Aktivitas Saya' }}
                    </a>
                @else
                    <a href="{{ url('/login') }}" class="hidden rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover sm:inline-flex">
                        Masuk
                    </a>
                @endif

                <button id="mobile-menu-toggle" type="button" class="inline-flex items-center justify-center rounded-lg border border-line p-2 text-civic hover:bg-slate-100 lg:hidden" aria-label="Buka menu navigasi">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden border-t border-line bg-surface px-4 py-4 lg:hidden">
            <div class="space-y-3 text-sm">
                <a href="{{ route('home') }}" class="block font-semibold text-civic">Beranda</a>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted">Profil Desa</p>
                    <div class="mt-1.5 space-y-1 pl-3 border-l border-line">
                        <a href="{{ route('profile') }}" class="block py-1 text-civic">Tentang & Demografi</a>
                        <a href="{{ route('officials') }}" class="block py-1 text-civic">Perangkat Desa</a>
                        <a href="{{ route('apbdes') }}" class="block py-1 text-civic">Transparansi APBDes</a>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted">Layanan</p>
                    <div class="mt-1.5 space-y-1 pl-3 border-l border-line">
                        <a href="{{ url('/layanan-surat') }}" class="block py-1 text-civic">Surat Pengantar & Persyaratan</a>
                        <a href="{{ url('/aduan') }}" class="block py-1 text-civic">Aduan Warga</a>
                        <a href="{{ url('/ambulans') }}" class="block py-1 text-civic">Ambulans Desa</a>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted">Informasi</p>
                    <div class="mt-1.5 space-y-1 pl-3 border-l border-line">
                        <a href="{{ route('posts.index') }}" class="block py-1 text-civic">Info Bansos & Agenda</a>
                        <a href="{{ route('umkms.index') }}" class="block py-1 text-civic">Direktori UMKM Warga</a>
                        <a href="{{ route('galleries.index') }}" class="block py-1 text-civic">Galeri & Bukti Pengerjaan</a>
                    </div>
                </div>
                <div class="pt-2 border-t border-line">
                    @if (session()->has('user_id'))
                        <a href="{{ session('user_role') === 'admin' ? url('/admin/dashboard') : url('/warga/aktivitas') }}" class="block w-full rounded-lg bg-brand px-4 py-2.5 text-center font-semibold text-white">
                            {{ session('user_role') === 'admin' ? 'Panel Admin' : 'Aktivitas Saya' }}
                        </a>
                    @else
                        <a href="{{ url('/login') }}" class="block w-full rounded-lg bg-brand px-4 py-2.5 text-center font-semibold text-white">
                            Masuk
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer Dinamis --}}
    <footer class="mt-16 border-t border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-3">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand text-xs font-bold text-white">SD</span>
                        <span class="text-sm font-bold tracking-tight text-civic">SAPA DESA · {{ $villageName }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-muted">
                        {{ $siteSettings['address'] ?? 'Jl. Poros Desa No. 01, Desa Cendana Asri, Kecamatan Mandiri' }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-civic">Tautan Cepat</h3>
                    <ul class="mt-3 space-y-2 text-sm text-muted">
                        <li><a href="{{ route('profile') }}" class="hover:text-brand">Profil & Demografi</a></li>
                        <li><a href="{{ route('apbdes') }}" class="hover:text-brand">Transparansi APBDes</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-brand">Info Bansos & Agenda</a></li>
                        <li><a href="{{ route('umkms.index') }}" class="hover:text-brand">Direktori UMKM Warga</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-civic">Posko & Layanan Darurat</h3>
                    <p class="mt-3 text-sm text-muted">Kontak Siaga Ambulans 24 Jam:</p>
                    <p class="mt-1 font-mono text-base font-semibold text-brand">{{ $emergencyPhone }}</p>
                    <p class="mt-2 text-xs text-muted">Petugas Siaga: {{ $siteSettings['driver_name'] ?? 'Tim Siaga Desa' }}</p>
                </div>
            </div>

            <div class="mt-8 border-t border-line pt-6 text-center text-xs text-muted">
                &copy; {{ date('Y') }} {{ $villageName }} — Portal Digital & Sistem Informasi Desa (SAPA DESA).
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', function () {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
