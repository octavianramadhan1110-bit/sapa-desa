@props([
    'tone' => 'mist',
    'href' => null,
    'eyebrow' => null,
    'title' => null,
    'subtitle' => null,
    'action' => null,
])

@php
    $tones = [
        'dark' => 'bg-[var(--ink)] text-white border border-[var(--ink)]',
        'gold' => 'bg-[var(--gold)] text-[var(--ink)] border border-[var(--gold-hover)]',
        'mist' => 'bg-[var(--surface-alt)] text-[var(--ink)] border border-[var(--line)]',
    ];

    $classes = 'flex flex-col gap-1.5 rounded-2xl p-5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--charcoal)] ' . ($tones[$tone] ?? $tones['mist']);
    $titleClasses = $tone === 'dark' ? 'text-xl font-bold leading-snug text-[var(--gold)]' : 'text-xl font-bold leading-snug text-[var(--ink)]';
    $mutedClasses = $tone === 'dark' ? 'text-white/75' : 'text-[var(--muted)]';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes . ' hover:opacity-95']) }}>
        @if ($eyebrow)
            <span class="text-xs font-semibold uppercase tracking-wide {{ $mutedClasses }}">{{ $eyebrow }}</span>
        @endif
        @if ($title)
            <strong class="{{ $titleClasses }}">{{ $title }}</strong>
        @endif
        @if ($subtitle)
            <span class="text-sm {{ $mutedClasses }}">{{ $subtitle }}</span>
        @endif
        {{ $slot }}
        @if ($action)
            <span class="mt-2 text-sm font-semibold">{{ $action }} &rarr;</span>
        @endif
    </a>
@else
    <div {{ $attributes->merge(['class' => $classes]) }}>
        @if ($eyebrow)
            <span class="text-xs font-semibold uppercase tracking-wide {{ $mutedClasses }}">{{ $eyebrow }}</span>
        @endif
        @if ($title)
            <strong class="{{ $titleClasses }}">{{ $title }}</strong>
        @endif
        @if ($subtitle)
            <span class="text-sm {{ $mutedClasses }}">{{ $subtitle }}</span>
        @endif
        {{ $slot }}
    </div>
@endif
