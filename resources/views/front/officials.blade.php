@extends('layouts.public')

@section('title', 'Perangkat Desa · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
            Perangkat Desa
        </h1>
        <p class="mt-2 max-w-2xl text-[15px] text-[var(--muted)]">
            Susunan pejabat dan pelaksana tugas pelayanan masyarakat desa.
        </p>

        @if ($officials->isNotEmpty())
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($officials as $official)
                    <x-card tone="mist">
                        @if ($official->photo_path && is_file(public_path('storage/' . $official->photo_path)))
                            <div class="mb-4 aspect-[4/3] w-full overflow-hidden rounded-xl bg-white">
                                <img src="{{ asset('storage/' . $official->photo_path) }}" alt="{{ $official->name }}" width="480" height="360" class="h-full w-full object-cover">
                            </div>
                        @endif
                        <span class="inline-block rounded-full bg-[var(--gold)] px-3 py-0.5 text-xs font-semibold text-[var(--ink)]">
                            {{ $official->position }}
                        </span>
                        <h2 class="mt-2.5 text-lg font-semibold text-[var(--ink)]">{{ $official->name }}</h2>
                        <p class="mt-1 text-sm text-[var(--muted)]">Bidang: {{ $official->division }}</p>
                    </x-card>
                @endforeach
            </div>
        @else
            <div class="mt-8">
                <x-empty-state title="Data perangkat desa belum tersedia" description="Susunan perangkat desa akan tampil di sini setelah ditambahkan Admin." />
            </div>
        @endif
    </div>
@endsection
