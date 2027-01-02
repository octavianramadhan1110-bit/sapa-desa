@props([
    'villageName' => 'Desa Cendana Asri',
])

@php
    $isLoggedIn = session()->has('user_id');
    $isAdmin = session('user_role') === 'admin';
    $accountUrl = $isLoggedIn ? ($isAdmin ? url('/admin/dashboard') : url('/warga/aktivitas')) : route('login');
    $accountLabel = $isLoggedIn ? ($isAdmin ? 'Panel Admin' : 'Aktivitas Saya') : 'Masuk';
@endphp

{{-- Navbar Satu Baris Putih Minimalis --}}
<header class="sticky top-0 z-40 border-b border-[var(--line)] bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-5 py-2.5">
        {{-- Kiri: Logo --}}
        <a href="{{ route('home') }}" class="inline-flex h-9 shrink-0 items-center rounded-lg text-[21px] font-extrabold tracking-[-0.03em] text-[var(--ink)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--charcoal)]">
            sapadesa.
        </a>

        {{-- Tengah: Menu Utama (Urutan Paling Sering Dicari: Beranda -> Layanan -> Informasi -> Profil Desa) --}}
        <nav aria-label="Navigasi utama" class="hidden items-center gap-2 text-sm font-medium lg:flex">
            <a href="{{ route('home') }}" class="inline-flex h-9 items-center whitespace-nowrap px-3 transition {{ request()->routeIs('home') ? 'border-b-2 border-[var(--gold)] font-semibold text-[var(--ink)]' : 'rounded-full text-[var(--muted)] hover:bg-[var(--surface-alt)] hover:text-[var(--ink)]' }}">
                Beranda
            </a>

            {{-- Dropdown Layanan --}}
            <div class="relative" data-dropdown>
                <button
                    type="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                    data-dropdown-trigger
                    class="inline-flex h-9 items-center gap-1.5 whitespace-nowrap px-3 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--charcoal)] {{ request()->routeIs('letters.*', 'complaints.*', 'ambulance.*') ? 'border-b-2 border-[var(--gold)] font-semibold text-[var(--ink)]' : 'rounded-full text-[var(--muted)] hover:bg-[var(--surface-alt)] hover:text-[var(--ink)]' }}"
                >
                    <span>Layanan</span>
                    <span data-dropdown-arrow aria-hidden="true" class="inline-block text-[11px] transition-transform duration-150">&#9662;</span>
                </button>
                <div data-dropdown-menu class="hidden absolute left-0 top-full z-50 w-56 pt-2">
                    <div class="rounded-2xl border border-[var(--line)] bg-white p-1.5 shadow-sm">
                        <a href="{{ route('letters.index') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('letters.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Surat Pengantar</span>
                            @if (request()->routeIs('letters.*'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                        <a href="{{ route('complaints.index') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('complaints.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Aduan Warga</span>
                            @if (request()->routeIs('complaints.*'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                        <a href="{{ route('ambulance.index') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('ambulance.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Ambulans Desa</span>
                            @if (request()->routeIs('ambulance.*'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>

            {{-- Dropdown Informasi --}}
            <div class="relative" data-dropdown>
                <button
                    type="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                    data-dropdown-trigger
                    class="inline-flex h-9 items-center gap-1.5 whitespace-nowrap px-3 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--charcoal)] {{ request()->routeIs('posts.*', 'umkms.*', 'galleries.*') ? 'border-b-2 border-[var(--gold)] font-semibold text-[var(--ink)]' : 'rounded-full text-[var(--muted)] hover:bg-[var(--surface-alt)] hover:text-[var(--ink)]' }}"
                >
                    <span>Informasi</span>
                    <span data-dropdown-arrow aria-hidden="true" class="inline-block text-[11px] transition-transform duration-150">&#9662;</span>
                </button>
                <div data-dropdown-menu class="hidden absolute left-0 top-full z-50 w-60 pt-2">
                    <div class="rounded-2xl border border-[var(--line)] bg-white p-1.5 shadow-sm">
                        <a href="{{ route('posts.index') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('posts.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Info Bansos & Agenda</span>
                            @if (request()->routeIs('posts.*'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                        <a href="{{ route('umkms.index') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('umkms.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Direktori UMKM</span>
                            @if (request()->routeIs('umkms.*'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                        <a href="{{ route('galleries.index') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('galleries.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Galeri & Bukti Pengerjaan</span>
                            @if (request()->routeIs('galleries.*'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>

            {{-- Dropdown Profil Desa --}}
            <div class="relative" data-dropdown>
                <button
                    type="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                    data-dropdown-trigger
                    class="inline-flex h-9 items-center gap-1.5 whitespace-nowrap px-3 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--charcoal)] {{ request()->routeIs('profile', 'officials', 'apbdes') ? 'border-b-2 border-[var(--gold)] font-semibold text-[var(--ink)]' : 'rounded-full text-[var(--muted)] hover:bg-[var(--surface-alt)] hover:text-[var(--ink)]' }}"
                >
                    <span>Profil Desa</span>
                    <span data-dropdown-arrow aria-hidden="true" class="inline-block text-[11px] transition-transform duration-150">&#9662;</span>
                </button>
                <div data-dropdown-menu class="hidden absolute left-0 top-full z-50 w-56 pt-2">
                    <div class="rounded-2xl border border-[var(--line)] bg-white p-1.5 shadow-sm">
                        <a href="{{ route('profile') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('profile') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Tentang & Demografi</span>
                            @if (request()->routeIs('profile'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                        <a href="{{ route('officials') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('officials') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Perangkat Desa</span>
                            @if (request()->routeIs('officials'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                        <a href="{{ route('apbdes') }}" class="flex h-9 items-center justify-between rounded-xl px-3 text-sm transition {{ request()->routeIs('apbdes') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                            <span>Transparansi APBDes</span>
                            @if (request()->routeIs('apbdes'))
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Kanan: Tombol Akun + Menu Mobile --}}
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ $accountUrl }}" class="hidden h-9 items-center rounded-full bg-[var(--charcoal)] px-4 text-sm font-semibold text-white transition hover:bg-[var(--ink)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--charcoal)] lg:inline-flex">
                {{ $accountLabel }}
            </a>

            <button
                id="mobile-menu-toggle"
                type="button"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="inline-flex h-9 items-center rounded-full border border-[var(--line)] bg-white px-4 text-sm font-semibold text-[var(--ink)] hover:bg-[var(--surface-alt)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--charcoal)] lg:hidden"
            >
                Menu
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden border-t border-[var(--line)] bg-white px-5 py-4 lg:hidden">
        <nav aria-label="Navigasi seluler" class="space-y-4 text-sm">
            <a href="{{ route('home') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('home') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'font-medium text-[var(--ink)]' }}">
                <span>Beranda</span>
                @if (request()->routeIs('home'))
                    <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                @endif
            </a>

            <div>
                <p class="px-3 text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Layanan</p>
                <div class="mt-1 space-y-1 border-l-2 border-[var(--gold)] pl-3">
                    <a href="{{ route('letters.index') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('letters.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Surat Pengantar</span>
                        @if (request()->routeIs('letters.*'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('complaints.index') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('complaints.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Aduan Warga</span>
                        @if (request()->routeIs('complaints.*'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('ambulance.index') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('ambulance.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Ambulans Desa</span>
                        @if (request()->routeIs('ambulance.*'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3 text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Informasi</p>
                <div class="mt-1 space-y-1 border-l-2 border-[var(--gold)] pl-3">
                    <a href="{{ route('posts.index') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('posts.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Info Bansos & Agenda</span>
                        @if (request()->routeIs('posts.*'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('umkms.index') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('umkms.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Direktori UMKM</span>
                        @if (request()->routeIs('umkms.*'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('galleries.index') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('galleries.*') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Galeri & Bukti Pengerjaan</span>
                        @if (request()->routeIs('galleries.*'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3 text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Profil Desa</p>
                <div class="mt-1 space-y-1 border-l-2 border-[var(--gold)] pl-3">
                    <a href="{{ route('profile') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('profile') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Tentang & Demografi</span>
                        @if (request()->routeIs('profile'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('officials') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('officials') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Perangkat Desa</span>
                        @if (request()->routeIs('officials'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('apbdes') }}" class="flex h-10 items-center justify-between rounded-xl px-3 {{ request()->routeIs('apbdes') ? 'bg-[var(--surface-alt)] font-semibold text-[var(--ink)]' : 'text-[var(--ink)]' }}">
                        <span>Transparansi APBDes</span>
                        @if (request()->routeIs('apbdes'))
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--gold)]" aria-hidden="true"></span>
                        @endif
                    </a>
                </div>
            </div>

            <div class="pt-2">
                <x-button variant="primary" :href="$accountUrl" class="w-full">
                    {{ $accountLabel }}
                </x-button>
            </div>
        </nav>
    </div>
</header>
