@props([
    'tone' => 'surface',
    'padding' => 'p-5',
])

@php
    $tones = [
        'surface' => 'bg-white border border-[var(--line)] text-[var(--ink)]',
        'mist' => 'bg-[var(--surface-alt)] border border-[var(--line)] text-[var(--ink)]',
        'gold' => 'bg-[var(--gold)]/15 border border-[var(--gold)]/60 text-[var(--ink)]',
    ];

    $classes = 'rounded-2xl ' . ($tones[$tone] ?? $tones['surface']) . ' ' . $padding;
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
