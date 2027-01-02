@extends('layouts.public')

@section('title', 'Direktori UMKM Warga · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
            Direktori UMKM Warga
        </h1>
        <p class="mt-2 max-w-2xl text-[15px] text-[var(--muted)]">
            Etalase produk dan jasa usaha mikro warga desa. Hubungi langsung pelaku usaha melalui WhatsApp.
        </p>

        <form method="GET" action="{{ route('umkms.index') }}" class="mt-6 flex max-w-xl flex-col gap-2.5 sm:flex-row sm:items-end">
            <div class="flex-1">
                <x-input
                    id="search-umkm"
                    name="q"
                    label="Cari Usaha"
                    :value="$search"
                    placeholder="Nama usaha, produk, pemilik, atau dusun..."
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
            <a href="{{ route('umkms.index', $search !== '' ? ['q' => $search] : []) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $categorySlug === '' ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                Semua Usaha
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('umkms.index', array_filter(['category' => $category->slug, 'q' => $search])) }}" class="inline-flex h-9 items-center rounded-full border px-3.5 text-sm font-medium transition {{ $categorySlug === $category->slug ? 'border-[var(--charcoal)] bg-[var(--charcoal)] font-semibold text-white' : 'border-[var(--line)] bg-white text-[var(--ink)] hover:bg-[var(--surface-alt)]' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if ($umkms->isNotEmpty())
            <div class="mt-8 grid gap-5 md:grid-cols-3">
                @foreach ($umkms as $umkm)
                    <x-card tone="mist" class="flex flex-col justify-between">
                        <div>
                            @if ($umkm->photo_path && is_file(public_path('storage/' . $umkm->photo_path)))
                                <div class="mb-4 aspect-[4/3] w-full overflow-hidden rounded-xl bg-white">
                                    <img src="{{ asset('storage/' . $umkm->photo_path) }}" alt="{{ $umkm->business_name }}" width="640" height="480" class="h-full w-full object-cover">
                                </div>
                            @endif
                            <small class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">{{ $umkm->category->name ?? 'UMKM' }}</small>
                            <h2 class="mt-1.5 text-lg font-semibold text-[var(--ink)]">{{ $umkm->business_name }}</h2>
                            <p class="mt-1 text-sm text-[var(--muted)]">{{ $umkm->owner_name }} · {{ $umkm->dusun_address }}</p>
                            <p class="mt-3 text-base font-bold text-[var(--ink)]">{{ $umkm->price_range }}</p>
                            <p class="mt-1.5 text-sm text-[var(--muted)]">{{ $umkm->description }}</p>
                        </div>

                        <div class="mt-5">
                            <x-button
                                variant="primary"
                                :href="'https://wa.me/' . preg_replace('/[^0-9]/', '', $umkm->whatsapp_number)"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Hubungi via WhatsApp
                            </x-button>
                        </div>
                    </x-card>
                @endforeach
            </div>
        @else
            <div class="mt-8">
                <x-empty-state title="UMKM tidak ditemukan" description="Belum ada usaha warga yang sesuai dengan kata kunci Anda.">
                    <x-button variant="secondary" :href="route('umkms.index')">Tampilkan semua</x-button>
                </x-empty-state>
            </div>
        @endif

        <div class="mt-8">
            {{ $umkms->links() }}
        </div>
    </div>
@endsection
