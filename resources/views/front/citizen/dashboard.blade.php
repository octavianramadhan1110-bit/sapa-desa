@extends('layouts.public')

@section('title', 'Aktivitas Saya · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        {{-- Header Sapaan & Tombol Keluar --}}
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[var(--line)] pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">
                    Area Warga{{ $user->rw_address ? ' · ' . $user->rw_address : '' }}
                </p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
                    Halo, {{ $user->name }}
                </h1>
                <p class="mt-1 text-sm text-[var(--muted)]">
                    Pantau seluruh pengajuan surat, aduan lingkungan, dan jadwal ambulans Anda di satu linimasa.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-button variant="gold" :href="route('letters.index')">Ajukan Surat</x-button>
                <x-button variant="secondary" :href="route('complaints.index')">Buat Aduan</x-button>
                <x-button variant="secondary" :href="route('ambulance.index')">Jadwal Ambulans</x-button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button type="submit" variant="danger">Keluar</x-button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-6 rounded-xl border border-[#BBF7D0] bg-[var(--success-bg)] px-4 py-3 text-sm font-medium text-[var(--success)]">
                {{ session('status') }}
            </div>
        @endif

        {{-- Ringkasan Singkat Milik Warga --}}
        <dl class="mt-6 grid grid-cols-3 gap-4">
            <x-tile tone="mist" eyebrow="Pengajuan Surat" :title="$letters->count() . ' berkas'" />
            <x-tile tone="mist" eyebrow="Aduan Warga" :title="$complaints->count() . ' laporan'" />
            <x-tile tone="mist" eyebrow="Jadwal Ambulans" :title="$ambulances->count() . ' jadwal'" />
        </dl>

        {{-- Opsi 2C: Filter Linimasa (Semua | Surat | Aduan | Ambulans) --}}
        <div class="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Filter aktivitas saya">
            <button type="button" data-filter="all" class="timeline-filter h-9 rounded-full border border-[var(--charcoal)] bg-[var(--charcoal)] px-4 text-sm font-semibold text-white">
                Semua ({{ $timeline->count() }})
            </button>
            <button type="button" data-filter="surat" class="timeline-filter h-9 rounded-full border border-[var(--line)] bg-white px-4 text-sm font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]">
                Surat ({{ $letters->count() }})
            </button>
            <button type="button" data-filter="aduan" class="timeline-filter h-9 rounded-full border border-[var(--line)] bg-white px-4 text-sm font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]">
                Aduan ({{ $complaints->count() }})
            </button>
            <button type="button" data-filter="ambulans" class="timeline-filter h-9 rounded-full border border-[var(--line)] bg-white px-4 text-sm font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]">
                Ambulans ({{ $ambulances->count() }})
            </button>
        </div>

        {{-- Linimasa Aktivitas Terbaru --}}
        @if ($timeline->isNotEmpty())
            <div class="mt-6 space-y-4" id="citizen-timeline">
                @foreach ($timeline as $item)
                    <div data-type="{{ $item['type'] }}" class="timeline-item rounded-2xl border border-[var(--line)] bg-white p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-full bg-[var(--surface-alt)] px-2.5 py-0.5 font-semibold text-[var(--ink)]">
                                        {{ $item['type_label'] }}
                                    </span>
                                    <span class="font-semibold text-[var(--muted)]">{{ $item['code'] }}</span>
                                    <span class="text-[var(--muted)]">· {{ $item['created_at']?->format('d M Y') }}</span>
                                </div>
                                <h2 class="mt-2 text-lg font-semibold text-[var(--ink)]">{{ $item['title'] }}</h2>
                                <p class="mt-1 text-sm text-[var(--muted)]">{{ $item['detail'] }}</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if (!empty($item['priority']))
                                    <x-status-badge :status="$item['priority']" />
                                @endif
                                <x-status-badge :status="$item['status']" />
                            </div>
                        </div>

                        @if (!empty($item['note']))
                            <div class="mt-4 rounded-xl border border-[var(--gold)]/60 bg-[var(--gold)]/15 px-4 py-3 text-sm text-[var(--ink)]">
                                <strong>Tanggapan Admin Desa:</strong> {{ $item['note'] }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-6">
                <x-empty-state title="Belum ada aktivitas layanan" description="Anda belum mengajukan surat, aduan, atau jadwal ambulans. Mulai dari tombol layanan di bawah ini.">
                    <div class="flex flex-wrap justify-center gap-2">
                        <x-button variant="primary" :href="route('letters.index')">Ajukan Surat Pertama</x-button>
                        <x-button variant="secondary" :href="route('complaints.index')">Buat Aduan</x-button>
                    </div>
                </x-empty-state>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const buttons = document.querySelectorAll('.timeline-filter');
        const items = document.querySelectorAll('.timeline-item');

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const target = btn.dataset.filter;
                buttons.forEach(function (b) {
                    const active = b === btn;
                    b.className = 'timeline-filter h-9 rounded-full border px-4 text-sm transition ' +
                        (active
                            ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white'
                            : 'border-[var(--line)] bg-white font-medium text-[var(--ink)] hover:bg-[var(--surface-alt)]');
                });

                items.forEach(function (el) {
                    el.classList.toggle('hidden', target !== 'all' && el.dataset.type !== target);
                });
            });
        });
    })();
</script>
@endpush
