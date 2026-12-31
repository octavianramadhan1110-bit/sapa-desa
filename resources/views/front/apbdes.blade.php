@extends('layouts.public')

@section('title', 'Transparansi APBDes — SAPA DESA')

@section('content')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto flex max-w-7xl flex-wrap items-end justify-between gap-4 px-4 py-10 sm:px-6 lg:px-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand">Akuntabilitas Publik</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-civic sm:text-3xl">Transparansi APBDes</h1>
                <p class="mt-2 text-sm text-muted">Ringkasan anggaran pendapatan, belanja, dan persentase realisasi desa.</p>
            </div>

            <form method="GET" action="{{ route('apbdes') }}" class="flex items-center gap-2">
                <label for="year" class="text-sm font-medium text-civic">Tahun Anggaran:</label>
                <select id="year" name="year" onchange="this.form.submit()" class="rounded-lg border border-line bg-surface px-3 py-2 font-mono text-sm text-civic focus:border-brand focus:outline-none">
                    @forelse ($availableYears as $year)
                        <option value="{{ $year }}" {{ (int) $selectedYear === (int) $year ? 'selected' : '' }}>{{ $year }}</option>
                    @empty
                        <option value="{{ $selectedYear }}">{{ $selectedYear }}</option>
                    @endforelse
                </select>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
        {{-- Ringkasan Total --}}
        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-line bg-surface p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Realisasi Pendapatan ({{ $selectedYear }})</p>
                <p class="mt-2 font-mono text-2xl font-bold text-brand">
                    Rp {{ number_format($totalIncomeRealized, 0, ',', '.') }}
                </p>
                <p class="mt-1 font-mono text-xs text-muted">
                    Target Anggaran: Rp {{ number_format($totalIncomeBudget, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-xl border border-line bg-surface p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Realisasi Belanja ({{ $selectedYear }})</p>
                <p class="mt-2 font-mono text-2xl font-bold text-civic">
                    Rp {{ number_format($totalExpenseRealized, 0, ',', '.') }}
                </p>
                <p class="mt-1 font-mono text-xs text-muted">
                    Pagu Anggaran: Rp {{ number_format($totalExpenseBudget, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Rincian Pendapatan & Belanja --}}
        <div class="mt-8 grid gap-8 lg:grid-cols-2">
            <div class="rounded-xl border border-line bg-surface p-6">
                <h2 class="text-lg font-bold tracking-tight text-civic">Rincian Pendapatan Desa</h2>
                <div class="mt-5 space-y-5">
                    @forelse ($incomes as $item)
                        @php
                            $pct = $item->budget_amount > 0 ? min(100, (int) round(($item->realized_amount / $item->budget_amount) * 100)) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span class="font-semibold text-civic">{{ $item->sector_name }}</span>
                                <span class="font-mono text-xs font-semibold text-brand">{{ $pct }}%</span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-brand" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-1.5 flex flex-wrap justify-between gap-2 font-mono text-xs text-muted">
                                <span>Realisasi: Rp {{ number_format($item->realized_amount, 0, ',', '.') }}</span>
                                <span>Anggaran: Rp {{ number_format($item->budget_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-muted">Belum ada data pendapatan untuk tahun {{ $selectedYear }}.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-line bg-surface p-6">
                <h2 class="text-lg font-bold tracking-tight text-civic">Rincian Belanja Desa</h2>
                <div class="mt-5 space-y-5">
                    @forelse ($expenses as $item)
                        @php
                            $pct = $item->budget_amount > 0 ? min(100, (int) round(($item->realized_amount / $item->budget_amount) * 100)) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-sm">
                                <span class="font-semibold text-civic">{{ $item->sector_name }}</span>
                                <span class="font-mono text-xs font-semibold text-brand">{{ $pct }}%</span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-brand" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-1.5 flex flex-wrap justify-between gap-2 font-mono text-xs text-muted">
                                <span>Realisasi: Rp {{ number_format($item->realized_amount, 0, ',', '.') }}</span>
                                <span>Anggaran: Rp {{ number_format($item->budget_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-muted">Belum ada data belanja untuk tahun {{ $selectedYear }}.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
