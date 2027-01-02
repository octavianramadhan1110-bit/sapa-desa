@extends('layouts.public')

@section('title', 'Masuk · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1000px] px-5 pt-10">
        <div class="grid overflow-hidden rounded-2xl border border-[var(--line)] bg-white lg:grid-cols-12">
            {{-- Panel Kiri Gelap (Opsi 1A) --}}
            <div class="relative flex flex-col justify-between overflow-hidden bg-[var(--ink)] p-7 text-white sm:p-10 lg:col-span-5">
                @if (is_file(public_path('images/hero.jpg')))
                    <img src="{{ asset('images/hero.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-20">
                @endif
                <div class="relative">
                    <span class="inline-block rounded-full bg-[var(--gold)] px-3 py-0.5 text-xs font-bold text-[var(--ink)]">
                        Portal Layanan Warga
                    </span>
                    <h1 class="mt-4 text-2xl font-bold leading-snug tracking-tight text-white">
                        Urus keperluan desa lebih cepat dari HP.
                    </h1>
                    <ul class="mt-6 space-y-3 text-sm text-white/85">
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[var(--gold)]">01</span>
                            <span>Ajukan surat pengantar tanpa bolak-balik ke Balai Desa.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[var(--gold)]">02</span>
                            <span>Pantau status aduan lingkungan dan balasan petugas.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[var(--gold)]">03</span>
                            <span>Jadwalkan ambulans untuk kontrol dan rujukan rumah sakit.</span>
                        </li>
                    </ul>
                </div>

                <p class="relative mt-8 border-t border-white/15 pt-4 text-xs text-white/70">
                    Data pribadi dan berkas pendukung surat hanya dapat dilihat oleh pemilik akun dan Admin Desa.
                </p>
            </div>

            {{-- Panel Kanan Form Putih --}}
            <div class="p-7 sm:p-10 lg:col-span-7">
                <h2 class="text-2xl font-bold tracking-tight text-[var(--ink)]">Masuk ke Akun</h2>
                <p class="mt-1.5 text-sm text-[var(--muted)]">
                    Gunakan email dan kata sandi yang terdaftar di sapadesa.
                </p>

                @if (session('status'))
                    <div class="mt-5 rounded-xl border border-[#BBF7D0] bg-[var(--success-bg)] px-4 py-3 text-sm font-medium text-[var(--success)]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-[#FECACA] bg-[var(--danger-bg)] px-4 py-3 text-sm text-[var(--danger)]">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
                    @csrf

                    <x-input
                        id="email"
                        name="email"
                        label="Alamat Email"
                        type="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@email.com"
                    />

                    <x-input
                        id="password"
                        name="password"
                        label="Kata Sandi"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                    />

                    <div class="pt-2">
                        <x-button type="submit" variant="primary" class="w-full">
                            Masuk Sekarang
                        </x-button>
                    </div>
                </form>

                <p class="mt-6 border-t border-[var(--line)] pt-5 text-center text-sm text-[var(--muted)]">
                    Belum memiliki akun warga?
                    <a href="{{ route('register') }}" class="font-semibold text-[var(--ink)] underline decoration-[var(--gold)] decoration-2 underline-offset-4">
                        Daftar akun baru
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
