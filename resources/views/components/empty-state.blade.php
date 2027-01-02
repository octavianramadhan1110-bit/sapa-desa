@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia saat ini.',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[var(--line)] bg-[var(--surface-alt)] px-6 py-9 text-center']) }}>
    <p class="text-base font-semibold text-[var(--ink)]">{{ $title }}</p>
    <p class="mt-1.5 text-sm text-[var(--muted)]">{{ $description }}</p>
    @if (trim($slot) !== '')
        <div class="mt-5 flex justify-center">
            {{ $slot }}
        </div>
    @endif
</div>
