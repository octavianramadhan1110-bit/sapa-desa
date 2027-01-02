@extends('layouts.public')

@section('title', 'Aduan Warga · sapadesa.')

@section('content')
    @php
        $showRecapTab = $priority !== '' || $status !== '' || request()->has('page') || request()->input('tab') === 'rekap';
    @endphp

    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
            Aduan Warga
        </h1>
        <p class="mt-1.5 max-w-xl text-[15px] text-[var(--muted)]">
            Sampaikan keluhan lingkungan secara langsung atau pantau perkembangan laporan warga lainnya.
        </p>

        {{-- Switch 2 Tab (Opsi 2C: Kirim Aduan | Pantau Rekap Aduan) --}}
        <div role="tablist" aria-label="Menu Aduan Warga" class="mt-6 inline-flex rounded-full border border-[var(--line)] bg-[var(--surface-alt)] p-1">
            <button
                id="tab-btn-kirim"
                type="button"
                role="tab"
                aria-selected="{{ $showRecapTab ? 'false' : 'true' }}"
                aria-controls="tab-panel-kirim"
                class="aduan-tab-btn h-9 rounded-full px-5 text-sm font-semibold transition {{ $showRecapTab ? 'text-[var(--muted)] hover:text-[var(--ink)]' : 'bg-[var(--charcoal)] text-white' }}"
            >
                Kirim Aduan
            </button>
            <button
                id="tab-btn-rekap"
                type="button"
                role="tab"
                aria-selected="{{ $showRecapTab ? 'true' : 'false' }}"
                aria-controls="tab-panel-rekap"
                class="aduan-tab-btn h-9 rounded-full px-5 text-sm font-semibold transition {{ $showRecapTab ? 'bg-[var(--charcoal)] text-white' : 'text-[var(--muted)] hover:text-[var(--ink)]' }}"
            >
                Pantau Rekap Aduan
            </button>
        </div>

        {{-- Tab 1: Form Kirim Aduan Fokus & Ramah Awam --}}
        <section id="tab-panel-kirim" role="tabpanel" aria-labelledby="tab-btn-kirim" class="{{ $showRecapTab ? 'hidden' : '' }} mt-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    {{-- TODO: hubungkan action POST /aduan pada Fase 4 --}}
                    <form method="GET" action="{{ route('login') }}" class="space-y-5 rounded-2xl border border-[var(--line)] bg-white p-6">
                        <x-input id="complaint_title" name="title" label="Apa masalah yang ingin dilaporkan?" placeholder="Contoh: Lampu jalan padam di pertigaan RW 02" />

                        {{-- Pilihan Prioritas Ramah Awam (2 Radio Card) --}}
                        <fieldset class="space-y-2">
                            <legend class="text-sm font-medium text-[var(--ink)]">Seberapa mendesak kondisi ini?</legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[var(--line)] bg-[var(--surface-alt)] p-3.5 transition has-[:checked]:border-[var(--charcoal)] has-[:checked]:bg-white">
                                    <input type="radio" name="priority" value="normal" checked class="mt-1 accent-[var(--charcoal)]">
                                    <div>
                                        <p class="text-sm font-semibold text-[var(--ink)]">Normal</p>
                                        <p class="mt-0.5 text-xs text-[var(--muted)]">Jalan berlubang, lampu mati, sampah, saluran mampet.</p>
                                    </div>
                                </label>
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[var(--line)] bg-[var(--surface-alt)] p-3.5 transition has-[:checked]:border-[var(--danger)] has-[:checked]:bg-[var(--danger-bg)]">
                                    <input type="radio" name="priority" value="darurat" class="mt-1 accent-[var(--danger)]">
                                    <div>
                                        <p class="text-sm font-semibold text-[var(--danger)]">Darurat</p>
                                        <p class="mt-0.5 text-xs text-[var(--muted)]">Pohon tumbang, banjir, kabel putus, bahaya mendesak.</p>
                                    </div>
                                </label>
                            </div>
                        </fieldset>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-input id="category_id" name="category_id" label="Kategori Masalah" type="select">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </x-input>

                            <x-input id="location" name="location" label="Lokasi Kejadian" placeholder="Contoh: Jl. Melati RT 02 / RW 03" />
                        </div>

                        <x-input id="description" name="description" label="Ceritakan singkat kondisinya" type="textarea" placeholder="Jelaskan kondisi di lapangan agar petugas mudah menindaklanjuti..." />

                        <div class="space-y-1.5">
                            <label for="photo" class="block text-sm font-medium text-[var(--ink)]">Foto Lokasi (Opsional)</label>
                            <label for="photo" class="flex flex-col items-center justify-center rounded-xl border border-dashed border-[var(--muted)]/40 bg-[var(--surface-alt)] px-4 py-4 text-center transition hover:border-[var(--charcoal)]">
                                <span id="complaint_photo_label" class="text-sm font-medium text-[var(--ink)]">Ketuk untuk pilih foto bukti (JPG/PNG, maks 2MB)</span>
                                <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                            </label>
                        </div>

                        <x-button type="submit" variant="primary">
                            Kirim Aduan Sekarang
                        </x-button>
                    </form>
                </div>

                <div class="space-y-4 lg:col-span-5">
                    <x-card tone="mist">
                        <h2 class="text-base font-bold text-[var(--ink)]">Bagaimana laporan diproses?</h2>
                        <ol class="mt-3 space-y-2.5 text-sm text-[var(--muted)]">
                            <li><strong class="text-[var(--ink)]">1. Dapat Kode Tiket:</strong> Setiap laporan otomatis mendapat kode (misal ADU-2026-001).</li>
                            <li><strong class="text-[var(--ink)]">2. Privasi Terjaga:</strong> Nama asli, lokasi detail, dan foto hanya dilihat oleh Anda dan Admin Desa.</li>
                            <li><strong class="text-[var(--ink)]">3. Pantau Balasan:</strong> Cek tanggapan perangkat desa kapan saja di halaman Aktivitas Saya.</li>
                        </ol>
                    </x-card>
                </div>
            </div>
        </section>

        {{-- Tab 2: Pantau Rekap Aduan Lega --}}
        <section id="tab-panel-rekap" role="tabpanel" aria-labelledby="tab-btn-rekap" class="{{ $showRecapTab ? '' : 'hidden' }} mt-8">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('complaints.index', ['tab' => 'rekap']) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $priority === '' && $status === '' ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                    Semua
                </a>
                <a href="{{ route('complaints.index', ['priority' => 'darurat']) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $priority === 'darurat' ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                    Darurat
                </a>
                <a href="{{ route('complaints.index', ['priority' => 'normal']) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $priority === 'normal' ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                    Normal
                </a>
                <a href="{{ route('complaints.index', ['status' => 'resolved']) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $status === 'resolved' ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                    Selesai
                </a>
            </div>

            <div class="mt-6">
                @if ($complaints->isNotEmpty())
                    <x-table :headers="['Kode Tiket', 'Pelapor', 'Kategori', 'Prioritas', 'Status', 'Tanggal']">
                        @foreach ($complaints as $complaint)
                            @php
                                $rwText = $complaint->user?->rw_address;
                                $maskedReporter = $rwText ? 'Warga ' . $rwText : 'Warga Desa';
                            @endphp
                            <tr>
                                <td class="px-4 py-3.5 font-semibold text-[var(--ink)]">{{ $complaint->ticket_code }}</td>
                                <td class="px-4 py-3.5 text-sm text-[var(--muted)]">{{ $maskedReporter }}</td>
                                <td class="px-4 py-3.5 text-sm">{{ $complaint->category->name ?? 'Umum' }}</td>
                                <td class="px-4 py-3.5"><x-status-badge :status="$complaint->priority" /></td>
                                <td class="px-4 py-3.5"><x-status-badge :status="$complaint->status" /></td>
                                <td class="px-4 py-3.5 text-sm text-[var(--muted)]">{{ $complaint->created_at?->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <x-empty-state title="Belum ada aduan pada filter ini" description="Rekap aduan warga akan tampil di sini." />
                @endif
            </div>

            <div class="mt-6">
                {{ $complaints->links() }}
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const btnKirim = document.getElementById('tab-btn-kirim');
        const btnRekap = document.getElementById('tab-btn-rekap');
        const panelKirim = document.getElementById('tab-panel-kirim');
        const panelRekap = document.getElementById('tab-panel-rekap');

        function switchTab(active) {
            const isKirim = active === 'kirim';
            panelKirim.classList.toggle('hidden', !isKirim);
            panelRekap.classList.toggle('hidden', isKirim);

            btnKirim.setAttribute('aria-selected', String(isKirim));
            btnRekap.setAttribute('aria-selected', String(!isKirim));

            btnKirim.className = 'aduan-tab-btn h-9 rounded-full px-5 text-sm font-semibold transition ' +
                (isKirim ? 'bg-[var(--charcoal)] text-white' : 'text-[var(--muted)] hover:text-[var(--ink)]');
            btnRekap.className = 'aduan-tab-btn h-9 rounded-full px-5 text-sm font-semibold transition ' +
                (!isKirim ? 'bg-[var(--charcoal)] text-white' : 'text-[var(--muted)] hover:text-[var(--ink)]');
        }

        btnKirim?.addEventListener('click', function () { switchTab('kirim'); });
        btnRekap?.addEventListener('click', function () { switchTab('rekap'); });

        const photoInput = document.getElementById('photo');
        const photoLabel = document.getElementById('complaint_photo_label');
        photoInput?.addEventListener('change', function () {
            const name = photoInput.files && photoInput.files[0] ? photoInput.files[0].name : '';
            photoLabel.textContent = name ? 'File dipilih: ' + name : 'Ketuk untuk pilih foto bukti (JPG/PNG, maks 2MB)';
        });
    })();
</script>
@endpush
