@extends('layouts.public')

@section('title', 'Perangkat Desa — SAPA DESA')

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Struktur Pemerintahan</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-civic sm:text-3xl">Perangkat Desa</h1>
            <p class="mt-2 text-sm text-muted">Susunan pejabat dan pelaksana tugas pelayanan masyarakat desa.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($officials as $official)
                <div class="overflow-hidden rounded-xl border border-line bg-surface">
                    @if ($official->photo_path)
                        <img src="{{ asset('storage/' . $official->photo_path) }}" alt="{{ $official->name }}" class="h-56 w-full object-cover">
                    @else
                        <div class="flex h-56 items-center justify-center bg-slate-100 text-2xl font-bold text-slate-400">
                            {{ strtoupper(substr($official->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="p-5">
                        <span class="inline-block rounded-full border border-emerald-200 bg-brand-tint px-2.5 py-0.5 text-xs font-semibold text-brand">
                            {{ $official->position }}
                        </span>
                        <h2 class="mt-2.5 text-base font-bold tracking-tight text-civic">{{ $official->name }}</h2>
                        <p class="mt-1 text-sm text-muted">Bidang: {{ $official->division }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface p-8 text-center text-sm text-muted">
                    Data perangkat desa belum tersedia.
                </div>
            @endforelse
        </div>
    </section>
@endsection
