@extends('layouts.public')

@section('title', 'Info Bansos & Agenda — SAPA DESA')

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Informasi Resmi</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-civic sm:text-3xl">Info Bansos & Agenda Desa</h1>
            <p class="mt-2 text-sm text-muted">Jadwal penyaluran bantuan sosial, pembangunan, posyandu, dan agenda kegiatan warga.</p>

            {{-- Catatan Privasi --}}
            <div class="mt-4 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-xs text-blue-700">
                <strong>Catatan Privasi:</strong> Demi perlindungan data pribadi warga, portal publik tidak menampilkan NIK, nomor KK, maupun daftar nama pribadi penerima bantuan sosial. Silakan cek jadwal sesi RW atau hubungi perangkat desa setempat.
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
        {{-- Pencarian & Filter --}}
        <form method="GET" action="{{ route('posts.index') }}" class="flex flex-col gap-3 rounded-xl border border-line bg-surface p-4 sm:flex-row sm:items-center">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari judul info, bansos, atau agenda..."
                class="flex-1 rounded-lg border border-line bg-canvas px-3.5 py-2 text-sm text-civic placeholder:text-slate-400 focus:border-brand focus:outline-none"
            >
            <select name="category" class="rounded-lg border border-line bg-canvas px-3.5 py-2 text-sm text-civic focus:border-brand focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" {{ $categorySlug === $category->slug ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-brand px-5 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover">
                Cari
            </button>
        </form>

        {{-- Daftar Artikel --}}
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @forelse ($posts as $post)
                <article class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface">
                    @if ($post->thumbnail_path)
                        <img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="{{ $post->title }}" class="h-44 w-full object-cover">
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 font-medium text-blue-700">
                                {{ $post->category->name ?? 'Informasi' }}
                            </span>
                            <span class="font-mono text-muted">{{ $post->created_at?->format('d M Y') }}</span>
                        </div>
                        <h2 class="mt-3 text-base font-bold tracking-tight text-civic">
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-brand">{{ $post->title }}</a>
                        </h2>
                        <p class="mt-2 flex-1 text-sm text-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>

                        @if ($post->event_date || $post->rw_session)
                            <div class="mt-3 space-y-1 border-t border-line pt-3 text-xs text-muted">
                                @if ($post->event_date)
                                    <p>Jadwal: <span class="font-mono font-medium text-civic">{{ $post->event_date }}</span></p>
                                @endif
                                @if ($post->rw_session)
                                    <p>Sesi: <span class="font-medium text-civic">{{ $post->rw_session }}</span></p>
                                @endif
                            </div>
                        @endif

                        <a href="{{ route('posts.show', $post->slug) }}" class="mt-4 text-xs font-semibold text-brand hover:text-brand-hover">
                            Baca Detail &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface p-10 text-center text-sm text-muted">
                    Tidak ada informasi yang sesuai dengan pencarian Anda.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
