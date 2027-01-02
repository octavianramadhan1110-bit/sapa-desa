@props([
    'image' => null,
    'alt' => '',
    'meta' => null,
    'title' => null,
    'excerpt' => null,
    'href' => null,
])

<article {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-2xl border border-[var(--line)] bg-white transition hover:border-[var(--muted)]/40']) }}>
    @if ($image)
        <a href="{{ $href ?? '#' }}" class="block aspect-[16/10] w-full overflow-hidden bg-[var(--surface-alt)]">
            <img src="{{ $image }}" alt="{{ $alt ?: $title }}" width="640" height="400" class="h-full w-full object-cover">
        </a>
    @endif

    <div class="flex flex-1 flex-col p-5">
        @if ($meta)
            <small class="text-[13px] font-medium text-[var(--muted)]">{{ $meta }}</small>
        @endif

        @if ($title)
            <h3 class="mt-1.5 text-lg font-semibold leading-snug text-[var(--ink)]">
                @if ($href)
                    <a href="{{ $href }}" class="hover:underline">{{ $title }}</a>
                @else
                    {{ $title }}
                @endif
            </h3>
        @endif

        @if ($excerpt)
            <p class="mt-2 flex-1 text-[15px] leading-relaxed text-[var(--muted)]">{{ $excerpt }}</p>
        @endif

        {{ $slot }}
    </div>
</article>
