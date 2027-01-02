@extends('layouts.public')

@section('title', 'Transparansi APBDes · sapadesa.')

@section('content')
    <div class="mx-auto max-w-[1200px] px-5 pt-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
                    Transparansi APBDes
                </h1>
                <p class="mt-2 max-w-2xl text-[15px] text-[var(--muted)]">
                    Ringkasan anggaran pendapatan, belanja, dan persentase realisasi desa.
                </p>
            </div>

            <form method="GET" action="{{ route('apbdes') }}" class="w-full sm:w-48">
                <x-input id="year" name="year" label="Tahun Anggaran" type="select" onchange="this.form.submit()">
                    @forelse ($availableYears as $year)
                        <option value="{{ $year }}" {{ (int) $selectedYear === (int) $year ? 'selected' : '' }}>{{ $year }}</option>
                    @empty
                        <option value="{{ $selectedYear }}">{{ $selectedYear }}</option>
                    @endforelse
                </x-input>
            </form>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2">
            <x-tile
                tone="gold"
                :eyebrow="'Realisasi Pendapatan (' . $selectedYear . ')'"
                :title="'Rp ' . number_format($totalIncomeRealized, 0, ',', '.')"
                :subtitle="'Target anggaran: Rp ' . number_format($totalIncomeBudget, 0, ',', '.')"
            />
            <x-tile
                tone="dark"
                :eyebrow="'Realisasi Belanja (' . $selectedYear . ')'"
                :title="'Rp ' . number_format($totalExpenseRealized, 0, ',', '.')"
                :subtitle="'Pagu anggaran: Rp ' . number_format($totalExpenseBudget, 0, ',', '.')"
            />
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <x-card>
                <h2 class="text-lg font-bold text-[var(--ink)]">Rincian Pendapatan Desa</h2>
                <div class="mt-5 space-y-5">
                    @forelse ($incomes as $item)
                        @php
                            $pct = $item->budget_amount > 0 ? min(100, (int) round(($item->realized_amount / $item->budget_amount) * 100)) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span class="font-semibold text-[var(--ink)]">{{ $item->sector_name }}</span>
                                <span class="font-semibold text-[var(--ink)]">{{ $pct }}%</span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[var(--surface-alt)]">
                                <div class="h-full rounded-full bg-[var(--gold)]" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-1.5 flex flex-wrap justify-between gap-2 text-xs text-[var(--muted)]">
                                <span>Realisasi: Rp {{ number_format($item->realized_amount, 0, ',', '.') }}</span>
                                <span>Anggaran: Rp {{ number_format($item->budget_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Belum ada data pendapatan untuk tahun {{ $selectedYear }}.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card>
                <h2 class="text-lg font-bold text-[var(--ink)]">Rincian Belanja Desa</h2>
                <div class="mt-5 space-y-5">
                    @forelse ($expenses as $item)
                        @php
                            $pct = $item->budget_amount > 0 ? min(100, (int) round(($item->realized_amount / $item->budget_amount) * 100)) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span class="font-semibold text-[var(--ink)]">{{ $item->sector_name }}</span>
                                <span class="font-semibold text-[var(--ink)]">{{ $pct }}%</span>
                            </div>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[var(--surface-alt)]">
                                <div class="h-full rounded-full bg-[var(--charcoal)]" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-1.5 flex flex-wrap justify-between gap-2 text-xs text-[var(--muted)]">
                                <span>Realisasi: Rp {{ number_format($item->realized_amount, 0, ',', '.') }}</span>
                                <span>Anggaran: Rp {{ number_format($item->budget_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Belum ada data belanja untuk tahun {{ $selectedYear }}.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
@endsection
