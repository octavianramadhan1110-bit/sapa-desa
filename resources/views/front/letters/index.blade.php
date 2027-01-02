@extends('layouts.public')

@section('title', 'Layanan Surat Pengantar · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        {{-- Header & Pencarian --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
                    Layanan Surat Pengantar
                </h1>
                <p class="mt-1.5 max-w-xl text-[15px] text-[var(--muted)]">
                    Pilih jenis surat yang Anda butuhkan, baca syaratnya, lalu klik Ajukan Surat untuk mengisi formulir.
                </p>
            </div>

            <form method="GET" action="{{ route('letters.index') }}" class="flex w-full gap-2 sm:w-auto">
                <label for="search-services" class="sr-only">Cari jenis surat</label>
                <input
                    id="search-services"
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari jenis surat..."
                    class="h-10 flex-1 rounded-full border border-[var(--line)] bg-[var(--surface-alt)] px-4 text-sm text-[var(--ink)] placeholder:text-[var(--muted)] focus:border-[var(--charcoal)] focus:bg-white focus:outline-none sm:w-56"
                >
                <x-button type="submit" variant="primary">Cari</x-button>
            </form>
        </div>

        {{-- Katalog Kartu Surat Lega (Opsi 1B) --}}
        @if ($services->isNotEmpty())
            <div class="mt-8 grid gap-5 md:grid-cols-2">
                @foreach ($services as $service)
                    <x-card tone="surface" padding="p-6" class="flex flex-col justify-between transition hover:border-[var(--muted)]/50">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full bg-[var(--gold)]/30 px-3 py-0.5 text-xs font-semibold text-[var(--ink)]">
                                    {{ $service->fee_info }}
                                </span>
                                <span class="text-xs font-medium text-[var(--muted)]">
                                    Estimasi: {{ $service->estimated_time }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-xl font-bold text-[var(--ink)]">{{ $service->title }}</h2>

                            <div class="mt-4 rounded-xl bg-[var(--surface-alt)] p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[var(--ink)]">Syarat Berkas</p>
                                <div class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-[var(--muted)]">{{ $service->requirements }}</div>
                            </div>

                            <details class="mt-3 text-sm text-[var(--muted)]">
                                <summary class="font-medium text-[var(--ink)] hover:underline">
                                    Lihat alur pengambilan surat
                                </summary>
                                <div class="mt-2 whitespace-pre-line pl-3 border-l-2 border-[var(--gold)] text-sm">{{ $service->procedure }}</div>
                            </details>
                        </div>

                        <div class="mt-6">
                            <x-button
                                type="button"
                                variant="primary"
                                class="open-letter-modal"
                                data-service-id="{{ $service->id }}"
                                data-service-title="{{ $service->title }}"
                            >
                                Ajukan Surat Ini
                            </x-button>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @else
            <div class="mt-8">
                <x-empty-state title="Layanan surat tidak ditemukan" description="Coba kata kunci lain atau tampilkan semua layanan surat.">
                    <x-button variant="secondary" :href="route('letters.index')">Tampilkan semua</x-button>
                </x-empty-state>
            </div>
        @endif
    </div>

    {{-- Modal Form Pengajuan Surat (Opsi 1B) --}}
    <div id="letter-modal" role="dialog" aria-modal="true" aria-labelledby="letter-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4">
        <div class="relative max-h-[90vh] w-full max-w-[520px] overflow-y-auto rounded-2xl border border-[var(--line)] bg-white p-6">
            <div class="flex items-start justify-between gap-4 border-b border-[var(--line)] pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Formulir Pengajuan</p>
                    <h2 id="letter-modal-title" class="mt-1 text-lg font-bold text-[var(--ink)]">Ajukan Surat Online</h2>
                </div>
                <button id="close-letter-modal" type="button" class="inline-flex h-9 items-center rounded-full border border-[var(--line)] px-3.5 text-xs font-semibold text-[var(--ink)] hover:bg-[var(--surface-alt)]">
                    Tutup
                </button>
            </div>

            <p class="mt-4 text-xs text-[var(--muted)]">
                Berkas pendukung (KTP/KK) disimpan di disk privat desa dan hanya dapat diakses oleh Anda serta Admin Desa.
            </p>

            {{-- TODO: hubungkan action POST /layanan-surat/ajukan pada Fase 4 --}}
            <form method="GET" action="{{ route('login') }}" class="mt-5 space-y-4">
                <x-input id="modal_public_service_id" name="public_service_id" label="Jenis Surat" type="select">
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->title }}</option>
                    @endforeach
                </x-input>

                <x-input
                    id="modal_purpose"
                    name="purpose"
                    label="Keperluan Surat"
                    type="textarea"
                    placeholder="Contoh: Syarat pendaftaran sekolah anak atau pengajuan beasiswa"
                />

                <div class="space-y-1.5">
                    <label for="modal_attachment" class="block text-sm font-medium text-[var(--ink)]">
                        Foto Berkas Pendukung (KTP / KK / Pengantar RT)
                    </label>
                    <label for="modal_attachment" class="flex flex-col items-center justify-center rounded-xl border border-dashed border-[var(--muted)]/40 bg-[var(--surface-alt)] px-4 py-5 text-center transition hover:border-[var(--charcoal)]">
                        <span id="modal_attachment_label" class="text-sm font-medium text-[var(--ink)]">Ketuk untuk pilih foto berkas (JPG/PNG, maks 2MB)</span>
                        <input id="modal_attachment" name="attachment" type="file" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                    </label>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 pt-2">
                    <x-button id="cancel-letter-modal" type="button" variant="secondary">Batal</x-button>
                    <x-button type="submit" variant="primary">Kirim Pengajuan</x-button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('letter-modal');
        const titleEl = document.getElementById('letter-modal-title');
        const selectEl = document.getElementById('modal_public_service_id');
        const closeBtn = document.getElementById('close-letter-modal');
        const cancelBtn = document.getElementById('cancel-letter-modal');
        const fileInput = document.getElementById('modal_attachment');
        const fileLabel = document.getElementById('modal_attachment_label');
        let lastTrigger = null;

        function openModal(btn) {
            lastTrigger = btn;
            if (selectEl && btn.dataset.serviceId) {
                selectEl.value = btn.dataset.serviceId;
            }
            if (titleEl && btn.dataset.serviceTitle) {
                titleEl.textContent = btn.dataset.serviceTitle;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            closeBtn?.focus();
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            lastTrigger?.focus();
        }

        document.querySelectorAll('.open-letter-modal').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openModal(btn);
            });
        });

        closeBtn?.addEventListener('click', closeModal);
        cancelBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        fileInput?.addEventListener('change', function () {
            const name = fileInput.files && fileInput.files[0] ? fileInput.files[0].name : '';
            fileLabel.textContent = name ? 'File dipilih: ' + name : 'Ketuk untuk pilih foto berkas (JPG/PNG, maks 2MB)';
        });
    })();
</script>
@endpush
