@extends('layouts.public')

@section('title', 'Ambulans Desa · sapadesa.')

@section('content')
    @php
        $ambulanceStatus = $settings['ambulance_status'] ?? 'siaga';
        $emergencyPhone = $settings['emergency_phone'] ?? '0811-2345-6789';
        $cleanPhone = preg_replace('/[^0-9]/', '', $emergencyPhone);
        $waPhone = str_starts_with($cleanPhone, '0') ? '62' . substr($cleanPhone, 1) : $cleanPhone;
        $driverName = $settings['driver_name'] ?? 'Tim Siaga Desa';
    @endphp

    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
            Ambulans Desa
        </h1>
        <p class="mt-1.5 max-w-xl text-[15px] text-[var(--muted)]">
            Pilih jalur layanan sesuai kebutuhan Anda. Seluruh layanan ambulans desa gratis untuk warga.
        </p>

        {{-- Split Decision: 2 Kartu Pilihan Jalur Berdampingan (Opsi 3B) --}}
        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            {{-- Jalur 1: Butuh Sekarang (Darurat 24 Jam) --}}
            <div class="flex flex-col justify-between rounded-2xl bg-[var(--ink)] p-6 text-white sm:p-8">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-white/75">Jalur 1 · Gawat Darurat</span>
                        <x-status-badge :status="$ambulanceStatus" />
                    </div>
                    <h2 class="mt-4 text-2xl font-bold text-white">Butuh Sekarang (24 Jam)</h2>
                    <p class="mt-2 text-sm leading-relaxed text-white/75">
                        Untuk keadaan darurat medis atau kecelakaan. Tidak perlu masuk akun dan tidak perlu mengisi formulir.
                    </p>

                    <div class="mt-6 rounded-xl bg-white/10 p-4">
                        <p class="text-xs text-white/70">Nomor Posko Siaga · {{ $driverName }}</p>
                        <p class="mt-1 text-2xl font-bold tracking-tight text-[var(--gold)]">{{ $emergencyPhone }}</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <x-button variant="gold" :href="'tel:' . preg_replace('/[^0-9+]/', '', $emergencyPhone)">
                        Telepon Posko
                    </x-button>
                    <x-button variant="glass" :href="'https://wa.me/' . $waPhone" target="_blank" rel="noopener noreferrer">
                        WhatsApp Posko
                    </x-button>
                </div>
            </div>

            {{-- Jalur 2: Jadwalkan Kontrol / Rujukan RS --}}
            <div class="flex flex-col justify-between rounded-2xl border border-[var(--line)] bg-[var(--surface-alt)] p-6 sm:p-8">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">Jalur 2 · Terencana</span>
                    <h2 class="mt-4 text-2xl font-bold text-[var(--ink)]">Jadwalkan Kontrol / Rujukan RS</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">
                        Untuk kontrol rutin rumah sakit atau penjemputan terjadwal minimal beberapa jam sebelumnya.
                    </p>

                    <div class="mt-6 rounded-xl border border-[var(--line)] bg-white p-4 text-sm text-[var(--muted)]">
                        <p class="font-semibold text-[var(--ink)]">Siapkan informasi berikut:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-4">
                            <li>Nama pasien dan alamat lengkap beserta patokan rumah</li>
                            <li>Nama rumah sakit atau puskesmas tujuan</li>
                            <li>Tanggal dan jam penjemputan</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-6">
                    <x-button id="toggle-ambulance-form" type="button" variant="primary" aria-expanded="false" aria-controls="panel-ambulance-form">
                        Isi Formulir Penjadwalan
                    </x-button>
                </div>
            </div>
        </div>

        {{-- Panel Form Penjadwalan (Terbuka Saat Dipilih) --}}
        <section id="panel-ambulance-form" class="mt-8 hidden">
            <div class="rounded-2xl border border-[var(--line)] bg-white p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[var(--line)] pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-[var(--ink)]">Formulir Jadwal Ambulans Terencana</h2>
                        <p class="mt-0.5 text-sm text-[var(--muted)]">Masuk akun warga terlebih dahulu agar jadwal tercatat dan mendapat konfirmasi petugas.</p>
                    </div>
                    <button id="close-ambulance-form" type="button" class="inline-flex h-9 items-center rounded-full border border-[var(--line)] px-4 text-xs font-semibold text-[var(--ink)] hover:bg-[var(--surface-alt)]">
                        Sembunyikan
                    </button>
                </div>

                {{-- TODO: hubungkan action POST /ambulans/ajukan pada Fase 4 --}}
                <form method="GET" action="{{ route('login') }}" class="mt-6 grid max-w-2xl gap-4 sm:grid-cols-2">
                    <x-input id="patient_name" name="patient_name" label="Nama Pasien" placeholder="Nama lengkap pasien" />

                    <x-input id="destination_hospital" name="destination_hospital" label="RS / Puskesmas Tujuan" placeholder="Contoh: RSUD Mandiri" />

                    <x-input id="pickup_address" name="pickup_address" label="Alamat & Patokan Rumah" placeholder="Dusun, RT/RW, patokan agar sopir mudah menemukan" />

                    <x-input id="pickup_datetime" name="pickup_datetime" label="Tanggal & Jam Penjemputan" type="datetime-local" />

                    <div class="sm:col-span-2">
                        <x-input id="notes" name="notes" label="Catatan Tambahan (Opsional)" type="textarea" placeholder="Kondisi pasien (misal: butuh kursi roda / oksigen)..." />
                    </div>

                    <div class="sm:col-span-2">
                        <x-button type="submit" variant="primary">
                            Ajukan Jadwal Ambulans
                        </x-button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const toggleBtn = document.getElementById('toggle-ambulance-form');
        const closeBtn = document.getElementById('close-ambulance-form');
        const panel = document.getElementById('panel-ambulance-form');

        toggleBtn?.addEventListener('click', function () {
            const isHidden = panel.classList.toggle('hidden');
            toggleBtn.setAttribute('aria-expanded', String(!isHidden));
            if (!isHidden) {
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });

        closeBtn?.addEventListener('click', function () {
            panel.classList.add('hidden');
            toggleBtn?.setAttribute('aria-expanded', 'false');
        });
    })();
</script>
@endpush
