@props([
    'status' => 'pending',
    'label' => null,
])

@php
    $map = [
        'siaga' => ['text' => 'Siaga', 'classes' => 'bg-[var(--success-bg)] text-[var(--success)] border-[#BBF7D0]', 'dot' => 'bg-[var(--success)]'],
        'bertugas' => ['text' => 'Sedang Bertugas', 'classes' => 'bg-[var(--warn-bg)] text-[var(--warn)] border-[#FCD34D]', 'dot' => 'bg-[#D97706]'],
        'tidak_tersedia' => ['text' => 'Tidak Tersedia', 'classes' => 'bg-[var(--danger-bg)] text-[var(--danger)] border-[#FECACA]', 'dot' => 'bg-[var(--danger)]'],
        'pending' => ['text' => 'Menunggu', 'classes' => 'bg-[var(--warn-bg)] text-[var(--warn)] border-[#FCD34D]', 'dot' => 'bg-[#D97706]'],
        'processing' => ['text' => 'Diproses', 'classes' => 'bg-[var(--warn-bg)] text-[var(--warn)] border-[#FCD34D]', 'dot' => 'bg-[#D97706]'],
        'in_progress' => ['text' => 'Diproses', 'classes' => 'bg-[var(--warn-bg)] text-[var(--warn)] border-[#FCD34D]', 'dot' => 'bg-[#D97706]'],
        'ready' => ['text' => 'Siap Diambil', 'classes' => 'bg-[var(--success-bg)] text-[var(--success)] border-[#BBF7D0]', 'dot' => 'bg-[var(--success)]'],
        'resolved' => ['text' => 'Selesai', 'classes' => 'bg-[var(--success-bg)] text-[var(--success)] border-[#BBF7D0]', 'dot' => 'bg-[var(--success)]'],
        'completed' => ['text' => 'Selesai', 'classes' => 'bg-[var(--success-bg)] text-[var(--success)] border-[#BBF7D0]', 'dot' => 'bg-[var(--success)]'],
        'approved' => ['text' => 'Disetujui', 'classes' => 'bg-[var(--success-bg)] text-[var(--success)] border-[#BBF7D0]', 'dot' => 'bg-[var(--success)]'],
        'published' => ['text' => 'Terbit', 'classes' => 'bg-[var(--success-bg)] text-[var(--success)] border-[#BBF7D0]', 'dot' => 'bg-[var(--success)]'],
        'draft' => ['text' => 'Draf', 'classes' => 'bg-[var(--surface-alt)] text-[var(--muted)] border-[var(--line)]', 'dot' => 'bg-[var(--muted)]'],
        'rejected' => ['text' => 'Ditolak', 'classes' => 'bg-[var(--danger-bg)] text-[var(--danger)] border-[#FECACA]', 'dot' => 'bg-[var(--danger)]'],
        'darurat' => ['text' => 'Darurat', 'classes' => 'bg-[var(--danger-bg)] text-[var(--danger)] border-[#FECACA]', 'dot' => 'bg-[var(--danger)]'],
        'normal' => ['text' => 'Normal', 'classes' => 'bg-[var(--surface-alt)] text-[var(--ink)] border-[var(--line)]', 'dot' => 'bg-[var(--charcoal)]'],
    ];

    $meta = $map[$status] ?? ['text' => ucfirst((string) $status), 'classes' => 'bg-[var(--surface-alt)] text-[var(--ink)] border-[var(--line)]', 'dot' => 'bg-[var(--muted)]'];
    $displayText = $label ?? $meta['text'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 rounded-full border px-3.5 py-1 text-sm font-semibold ' . $meta['classes']]) }}>
    <span class="h-2 w-2 rounded-full {{ $meta['dot'] }}" aria-hidden="true"></span>
    <span>{{ $displayText }}</span>
</span>
