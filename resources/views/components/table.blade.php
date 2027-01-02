@props([
    'headers' => [],
])

<div class="w-full overflow-x-auto rounded-2xl border border-[var(--line)] bg-white">
    <table {{ $attributes->merge(['class' => 'w-full border-collapse text-left text-[15px] text-[var(--ink)]']) }}>
        @if (!empty($headers))
            <thead class="border-b border-[var(--line)] bg-[var(--surface-alt)]">
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody class="divide-y divide-[var(--line)]">
            {{ $slot }}
        </tbody>
    </table>
</div>
