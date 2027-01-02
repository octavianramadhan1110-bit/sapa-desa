@extends('layouts.public')

@section('title', $post->title . ' · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[820px] px-5 pt-10">
        <x-button variant="secondary" :href="route('posts.index')">
            Kembali ke Info
        </x-button>

        <article class="mt-6">
            @if ($post->thumbnail_path && is_file(public_path('storage/' . $post->thumbnail_path)))
                <div class="mb-6 aspect-[16/9] w-full overflow-hidden rounded-2xl border border-[var(--line)] bg-[var(--surface-alt)]">
                    <img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="{{ $post->title }}" width="960" height="540" class="h-full w-full object-cover">
                </div>
            @endif

            <small class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">
                {{ $post->category->name ?? 'Informasi' }} · {{ $post->created_at?->format('d M Y') }}
                @if ($post->user)
                    · {{ $post->user->name }}
                @endif
            </small>

            <h1 class="mt-2 text-2xl font-bold leading-snug tracking-tight text-[var(--ink)] sm:text-3xl">
                {{ $post->title }}
            </h1>

            @if ($post->event_date || $post->location || $post->rw_session)
                <dl class="mt-5 grid gap-4 rounded-2xl border border-[var(--line)] bg-[var(--surface-alt)] p-5 text-sm sm:grid-cols-3">
                    <div>
                        <dt class="text-xs font-medium text-[var(--muted)]">Tanggal / Jadwal</dt>
                        <dd class="mt-1 font-semibold text-[var(--ink)]">{{ $post->event_date ? $post->event_date->format('d M Y') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[var(--muted)]">Lokasi</dt>
                        <dd class="mt-1 font-semibold text-[var(--ink)]">{{ $post->location ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[var(--muted)]">Sesi / Wilayah</dt>
                        <dd class="mt-1 font-semibold text-[var(--ink)]">{{ $post->rw_session ?? '-' }}</dd>
                    </div>
                </dl>
            @endif

            <div class="mt-6 whitespace-pre-line text-[15px] leading-relaxed text-[var(--ink)] sm:text-base">
                {{ $post->content }}
            </div>

            <x-card tone="gold" padding="p-4" class="mt-8">
                <p class="text-sm text-[var(--ink)]">
                    <strong>Perlindungan Privasi:</strong> Daftar nama pribadi, NIK, dan nomor KK penerima bantuan tidak dipublikasikan secara terbuka.
                </p>
            </x-card>
        </article>
    </div>
@endsection
