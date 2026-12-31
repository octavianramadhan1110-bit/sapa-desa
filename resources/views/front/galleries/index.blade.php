@extends('layouts.public')

@section('title', 'Galeri & Bukti Pengerjaan — SAPA DESA')

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Dokumentasi</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-civic sm:text-3xl">Galeri & Bukti Pengerjaan</h1>
            <p class="mt-2 text-sm text-muted">Dokumentasi kegiatan desa, pembangunan fasilitas umum, dan bukti pengerjaan proyek.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
        {{-- Filter Kategori --}}
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('galleries.index') }}" class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $categorySlug === '' ? 'border-brand bg-brand text-white' : 'border-line bg-surface text-civic hover:bg-slate-50' }}">
                Semua Kategori
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('galleries.index', ['category' => $category->slug]) }}" class="rounded-full border px-4 py-1.5 text-xs font-semibold transition {{ $categorySlug === $category->slug ? 'border-brand bg-brand text-white' : 'border-line bg-surface text-civic hover:bg-slate-50' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Grid Galeri --}}
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($galleries as $gallery)
                <button
                    type="button"
                    data-image="{{ asset('storage/' . $gallery->image_path) }}"
                    data-title="{{ $gallery->title }}"
                    data-description="{{ $gallery->description }}"
                    data-category="{{ $gallery->category->name ?? 'Galeri' }}"
                    class="gallery-item group overflow-hidden rounded-xl border border-line bg-surface text-left transition hover:border-brand"
                >
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="h-52 w-full object-cover transition duration-300 group-hover:scale-105">
                    <div class="p-4">
                        <span class="text-xs font-semibold text-brand">{{ $gallery->category->name ?? 'Galeri' }}</span>
                        <h2 class="mt-1 text-base font-bold tracking-tight text-civic">{{ $gallery->title }}</h2>
                        @if ($gallery->description)
                            <p class="mt-1 line-clamp-2 text-xs text-muted">{{ $gallery->description }}</p>
                        @endif
                    </div>
                </button>
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface p-10 text-center text-sm text-muted">
                    Belum ada foto pada kategori ini.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $galleries->links() }}
        </div>
    </section>

    {{-- Modal Lightbox --}}
    <div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-civic/80 p-4 backdrop-blur-sm">
        <div class="relative w-full max-w-2xl overflow-hidden rounded-xl border border-line bg-surface">
            <button id="lightbox-close" type="button" class="absolute right-3 top-3 rounded-lg bg-civic/80 px-3 py-1.5 text-xs font-semibold text-white hover:bg-civic">
                Tutup
            </button>
            <img id="lightbox-image" src="" alt="" class="max-h-[70vh] w-full bg-slate-100 object-contain">
            <div class="p-5">
                <span id="lightbox-category" class="text-xs font-semibold text-brand"></span>
                <h3 id="lightbox-title" class="mt-1 text-lg font-bold text-civic"></h3>
                <p id="lightbox-description" class="mt-1 text-sm text-muted"></p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('gallery-lightbox');
        const img = document.getElementById('lightbox-image');
        const title = document.getElementById('lightbox-title');
        const desc = document.getElementById('lightbox-description');
        const cat = document.getElementById('lightbox-category');
        const closeBtn = document.getElementById('lightbox-close');

        document.querySelectorAll('.gallery-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                img.src = btn.dataset.image || '';
                img.alt = btn.dataset.title || '';
                title.textContent = btn.dataset.title || '';
                desc.textContent = btn.dataset.description || '';
                cat.textContent = btn.dataset.category || '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        closeBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    })();
</script>
@endpush
