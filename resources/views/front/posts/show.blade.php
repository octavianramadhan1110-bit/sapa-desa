@extends('layouts.public')

@section('title', $post->title . ' — SAPA DESA')

@section('content')
    <section class="mx-auto max-w-4xl px-4 pt-10 sm:px-6 lg:px-8">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand hover:text-brand-hover">
            &larr; Kembali ke Info Bansos & Agenda
        </a>

        <article class="mt-6 overflow-hidden rounded-xl border border-line bg-surface">
            @if ($post->thumbnail_path)
                <img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="{{ $post->title }}" class="h-64 w-full object-cover sm:h-80">
            @endif

            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-3 text-xs">
                    <span class="rounded-full border border-blue-200 bg-blue-50 px-3 py-1 font-semibold text-blue-700">
                        {{ $post->category->name ?? 'Informasi' }}
                    </span>
                    <span class="font-mono text-muted">Diterbitkan: {{ $post->created_at?->format('d M Y') }}</span>
                    @if ($post->user)
                        <span class="text-muted">Oleh: {{ $post->user->name }}</span>
                    @endif
                </div>

                <h1 class="mt-4 text-2xl font-bold tracking-tight text-civic sm:text-3xl">{{ $post->title }}</h1>

                @if ($post->event_date || $post->location || $post->rw_session)
                    <div class="mt-6 grid gap-3 rounded-lg border border-line bg-canvas p-4 text-sm sm:grid-cols-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Tanggal / Jadwal</p>
                            <p class="mt-1 font-mono font-medium text-civic">{{ $post->event_date ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Lokasi</p>
                            <p class="mt-1 font-medium text-civic">{{ $post->location ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Sesi / Wilayah</p>
                            <p class="mt-1 font-medium text-civic">{{ $post->rw_session ?? '-' }}</p>
                        </div>
                    </div>
                @endif

                <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-civic sm:text-base">
                    {{ $post->content }}
                </div>

                <div class="mt-8 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-xs text-blue-700">
                    <strong>Perlindungan Privasi:</strong> Daftar nama pribadi, NIK, dan nomor KK penerima bantuan tidak dipublikasikan secara terbuka.
                </div>
            </div>
        </article>
    </section>
@endsection
