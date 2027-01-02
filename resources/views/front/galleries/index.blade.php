@extends('layouts.public')

@section('title', 'Galeri & Bukti Pengerjaan · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
            Galeri & Bukti Pengerjaan
        </h1>
        <p class="mt-2 max-w-2xl text-[15px] text-[var(--muted)]">
            Dokumentasi kegiatan desa, pembangunan fasilitas umum, dan bukti pengerjaan proyek.
        </p>

        <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('galleries.index') }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $categorySlug === '' ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                Semua Kategori
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('galleries.index', ['category' => $category->slug]) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $categorySlug === $category->slug ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @php
            $visibleGalleries = $galleries->filter(fn ($g) => !empty($g->image_path) && is_file(public_path('storage/' . $g->image_path)));
        @endphp

        @if ($visibleGalleries->isNotEmpty())
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($visibleGalleries as $gallery)
                    <button
                        type="button"
                        data-image="{{ asset('storage/' . $gallery->image_path) }}"
                        data-title="{{ $gallery->title }}"
                        data-description="{{ $gallery->description }}"
                        data-category="{{ $gallery->category->name ?? 'Galeri' }}"
                        class="gallery-item flex flex-col overflow-hidden rounded-2xl border border-[var(--line)] bg-white text-left transition hover:border-[var(--muted)]/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--gold)]"
                    >
                        <div class="aspect-[4/3] w-full overflow-hidden bg-[var(--surface-alt)]">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" width="480" height="360" class="h-full w-full object-cover">
                        </div>
                        <div class="p-5">
                            <small class="text-xs font-semibold text-[var(--muted)]">{{ $gallery->category->name ?? 'Galeri' }}</small>
                            <h2 class="mt-1 text-lg font-semibold text-[var(--ink)]">{{ $gallery->title }}</h2>
                            @if ($gallery->description)
                                <p class="mt-1.5 line-clamp-2 text-sm text-[var(--muted)]">{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>
        @else
            <div class="mt-8">
                <x-empty-state title="Belum ada foto pada kategori ini" description="Dokumentasi foto akan tampil di sini setelah file gambar diunggah Admin." />
            </div>
        @endif

        <div class="mt-8">
            {{ $galleries->links() }}
        </div>
    </div>

    <div id="gallery-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-title" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4">
        <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-[var(--line)] bg-white">
            <div class="flex items-center justify-between border-b border-[var(--line)] px-5 py-3.5">
                <span id="lightbox-category" class="text-sm font-semibold text-[var(--ink)]"></span>
                <x-button id="lightbox-close" variant="secondary" type="button">
                    Tutup
                </x-button>
            </div>
            <img id="lightbox-image" src="" alt="" class="max-h-[65vh] w-full bg-[var(--surface-alt)] object-contain">
            <div class="p-5">
                <h3 id="lightbox-title" class="text-lg font-semibold text-[var(--ink)]"></h3>
                <p id="lightbox-description" class="mt-1.5 text-sm text-[var(--muted)]"></p>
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
        let lastTrigger = null;

        document.querySelectorAll('.gallery-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                lastTrigger = btn;
                img.src = btn.dataset.image || '';
                img.alt = btn.dataset.title || '';
                title.textContent = btn.dataset.title || '';
                desc.textContent = btn.dataset.description || '';
                cat.textContent = btn.dataset.category || '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                closeBtn?.focus();
            });
        });

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            lastTrigger?.focus();
        }

        closeBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>
@endpush
