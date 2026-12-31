@extends('layouts.public')

@section('title', 'Direktori UMKM Warga — SAPA DESA')

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Ekonomi Warga</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-civic sm:text-3xl">Direktori UMKM Warga</h1>
            <p class="mt-2 text-sm text-muted">Etalase produk dan jasa usaha mikro warga desa. Hubungi langsung pelaku usaha melalui WhatsApp.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('umkms.index') }}" class="flex flex-col gap-3 rounded-xl border border-line bg-surface p-4 sm:flex-row sm:items-center">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama usaha, produk, pemilik, atau dusun..."
                class="flex-1 rounded-lg border border-line bg-canvas px-3.5 py-2 text-sm text-civic placeholder:text-slate-400 focus:border-brand focus:outline-none"
            >
            <select name="category" class="rounded-lg border border-line bg-canvas px-3.5 py-2 text-sm text-civic focus:border-brand focus:outline-none">
                <option value="">Semua Kategori Usaha</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" {{ $categorySlug === $category->slug ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-brand px-5 py-2 text-sm font-semibold text-white transition hover:bg-brand-hover">
                Filter
            </button>
        </form>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @forelse ($umkms as $umkm)
                <div class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface">
                    @if ($umkm->photo_path)
                        <img src="{{ asset('storage/' . $umkm->photo_path) }}" alt="{{ $umkm->business_name }}" class="h-48 w-full object-cover">
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <span class="w-fit rounded-full border border-line bg-canvas px-2.5 py-0.5 text-xs font-medium text-muted">
                            {{ $umkm->category->name ?? 'UMKM' }}
                        </span>
                        <h2 class="mt-3 text-lg font-bold tracking-tight text-civic">{{ $umkm->business_name }}</h2>
                        <p class="mt-1 text-xs text-muted">Pemilik: {{ $umkm->owner_name }} · {{ $umkm->dusun_address }}</p>
                        <p class="mt-2 font-mono text-sm font-semibold text-brand">{{ $umkm->price_range }}</p>
                        <p class="mt-3 flex-1 text-sm text-muted">{{ $umkm->description }}</p>

                        <a
                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $umkm->whatsapp_number) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-5 inline-flex items-center justify-center rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-hover"
                        >
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface p-10 text-center text-sm text-muted">
                    Belum ada UMKM yang sesuai dengan pencarian Anda.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $umkms->links() }}
        </div>
    </section>
@endsection
