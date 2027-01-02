@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'type' => 'text',
    'error' => null,
])

@php
    $inputId = $id ?? $name ?? uniqid('input_');
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-[var(--ink)]">
            {{ $label }}
        </label>
    @endif

    @if ($type === 'textarea')
        <textarea
            id="{{ $inputId }}"
            name="{{ $name }}"
            {{ $attributes->merge(['class' => 'min-h-[108px] w-full rounded-xl border border-[var(--line)] bg-white px-3.5 py-2.5 text-sm text-[var(--ink)] placeholder:text-[var(--muted)] focus:border-[var(--charcoal)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--gold)]']) }}
        >{{ $slot }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $inputId }}"
            name="{{ $name }}"
            {{ $attributes->merge(['class' => 'h-10 w-full rounded-xl border border-[var(--line)] bg-white px-3.5 text-sm text-[var(--ink)] focus:border-[var(--charcoal)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--gold)]']) }}
        >
            {{ $slot }}
        </select>
    @else
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            {{ $attributes->merge(['class' => 'h-10 w-full rounded-xl border border-[var(--line)] bg-white px-3.5 text-sm text-[var(--ink)] placeholder:text-[var(--muted)] focus:border-[var(--charcoal)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--gold)]']) }}
        >
    @endif

    @if ($error)
        <p class="text-sm font-medium text-[var(--danger)]">{{ $error }}</p>
    @endif
</div>
