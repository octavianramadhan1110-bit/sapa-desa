@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex h-10 items-center justify-center rounded-full px-5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';

    $variants = [
        'primary' => 'bg-[var(--charcoal)] text-white hover:bg-[var(--ink)] focus-visible:ring-[var(--charcoal)]',
        'gold' => 'bg-[var(--gold)] text-[var(--ink)] hover:bg-[var(--gold-hover)] focus-visible:ring-[var(--ink)]',
        'hero' => 'bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)] focus-visible:ring-white',
        'glass' => 'border border-white/50 bg-black/30 text-white hover:bg-black/45 focus-visible:ring-white',
        'secondary' => 'border border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)] focus-visible:ring-[var(--charcoal)]',
        'danger' => 'bg-[var(--danger)] text-white hover:bg-[#991B1B] focus-visible:ring-[var(--danger)]',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
