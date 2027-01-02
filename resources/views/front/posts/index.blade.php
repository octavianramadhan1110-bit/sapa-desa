@extends('layouts.public')

@section('title', 'Info Bansos & Agenda · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
            Info Bansos & Agenda
        </h1>
        <p class="mt-2 max-w-2xl text-[15px] text-[var(--muted)]">
            Jadwal penyaluran bantuan sosial, pembangunan, posyandu, dan agenda kegiatan warga.
        </p>

        <x-card tone="gold" padding="p-4" class="mt-5">
            <p class="text-sm text-[var(--ink)]">
                <strong>Catatan Privasi:</strong> Demi perlindungan data warga, portal ini tidak menampilkan NIK, nomor KK, maupun daftar nama pribadi penerima bantuan sosial.
            </p>
        </x-card>

        <form method="GET" action="{{ route('posts.index') }}" class="mt-6 flex max-w-xl flex-col gap-2.5 sm:flex-row sm:items-end">
            <div class="flex-1">
                <x-input
                    id="search-posts"
                    name="q"
                    label="Cari Informasi"
                    :value="$search"
                    placeholder="Ketik judul info, bansos, atau agenda..."
                />
            </div>
            @if ($categorySlug !== '')
                <input type="hidden" name="category" value="{{ $categorySlug }}">
            @endif
            <x-button type="submit" variant="primary" class="sm:shrink-0">
                Cari
            </x-button>
        </form>

        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('posts.index', $search !== '' ? ['q' => $search] : []) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $categorySlug === '' ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('posts.index', array_filter(['category' => $category->slug, 'q' => $search])) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $categorySlug === $category->slug ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if ($posts->isNotEmpty())
            <div class="mt-8 grid gap-5 md:grid-cols-3">
                @foreach ($posts as $post)
                    @php
                        $thumb = $post->thumbnail_path && is_file(public_path('storage/' . $post->thumbnail_path))
                            ? asset('storage/' . $post->thumbnail_path)
                            : null;
                    @endphp
                    <x-post-card
                        :image="$thumb"
                        :alt="$post->title"
                        :meta="($post->category->name ?? 'Informasi') . ' · ' . $post->created_at?->format('d M Y')"
                        :title="$post->title"
                        :excerpt="\Illuminate\Support\Str::limit($post->excerpt, 110)"
                        :href="route('posts.show', $post->slug)"
                    >
                        @if ($post->event_date || $post->rw_session)
                            <div class="mt-3 text-xs text-[var(--muted)]">
                                @if ($post->event_date)
                                    <span>Jadwal: {{ $post->event_date->format('d M Y') }}</span>
                                @endif
                                @if ($post->rw_session)
                                    <span class="block">{{ $post->rw_session }}</span>
                                @endif
                            </div>
                        @endif
                    </x-post-card>
                @endforeach
            </div>
        @else
            <div class="mt-8">
                <x-empty-state title="Informasi tidak ditemukan" description="Tidak ada artikel atau jadwal yang cocok dengan pencarian Anda.">
                    <x-button variant="secondary" :href="route('posts.index')">Tampilkan semua</x-button>
                </x-empty-state>
            </div>
        @endif

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
