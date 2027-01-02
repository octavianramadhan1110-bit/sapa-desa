@extends('layouts.public')

@section('title', 'Daftar Akun Warga · sapadesa.')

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
                        Registrasi Warga
                    </span>
                    <h1 class="mt-4 text-2xl font-bold leading-snug tracking-tight text-white">
                        Buat satu akun untuk seluruh layanan desa.
                    </h1>
                    <ul class="mt-6 space-y-3 text-sm text-white/85">
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[var(--gold)]">01</span>
                            <span>Pendaftaran gratis tanpa perlu memasukkan NIK atau nomor KK.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[var(--gold)]">02</span>
                            <span>Akun langsung aktif dan siap dipakai mengajukan layanan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[var(--gold)]">03</span>
                            <span>Semua riwayat surat, aduan, dan ambulans tersimpan rapi.</span>
                        </li>
                    </ul>
                </div>

                <p class="relative mt-8 border-t border-white/15 pt-4 text-xs text-white/70">
                    Akun warga terdaftar otomatis berstatus Warga dan dilindungi kebijakan privasi desa.
                </p>
            </div>

            {{-- Panel Kanan Form Putih --}}
            <div class="p-7 sm:p-10 lg:col-span-7">
                <h2 class="text-2xl font-bold tracking-tight text-[var(--ink)]">Daftar Akun Warga</h2>
                <p class="mt-1.5 text-sm text-[var(--muted)]">
                    Lengkapi data singkat berikut untuk mulai menggunakan layanan daring desa.
                </p>

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-[#FECACA] bg-[var(--danger-bg)] px-4 py-3 text-sm text-[var(--danger)]">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
                    @csrf

                    <x-input
                        id="name"
                        name="name"
                        label="Nama Lengkap"
                        :value="old('name')"
                        required
                        autofocus
                        placeholder="Contoh: Budi Santoso"
                    />

                    <x-input
                        id="email"
                        name="email"
                        label="Alamat Email"
                        type="email"
                        :value="old('email')"
                        required
                        autocomplete="email"
                        placeholder="nama@email.com"
                    />

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-input
                            id="phone"
                            name="phone"
                            label="No. HP / WhatsApp"
                            :value="old('phone')"
                            placeholder="08xxxxxxxxxx"
                        />

                        <x-input
                            id="rw_address"
                            name="rw_address"
                            label="Alamat RT / RW"
                            :value="old('rw_address')"
                            placeholder="RW 03 / RT 02"
                        />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-input
                            id="password"
                            name="password"
                            label="Kata Sandi"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                        />

                        <x-input
                            id="password_confirmation"
                            name="password_confirmation"
                            label="Ulangi Kata Sandi"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Ketik ulang kata sandi"
                        />
                    </div>

                    <div class="pt-2">
                        <x-button type="submit" variant="primary" class="w-full">
                            Daftar Akun Warga
                        </x-button>
                    </div>
                </form>

                <p class="mt-6 border-t border-[var(--line)] pt-5 text-center text-sm text-[var(--muted)]">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[var(--ink)] underline decoration-[var(--gold)] decoration-2 underline-offset-4">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
