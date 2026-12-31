<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Official;
use App\Models\VillageSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil, sejarah, visi-misi, dan demografi desa.
     */
    public function profile(): View
    {
        $settings = VillageSetting::query()->pluck('value', 'key')->toArray();

        return view('front.profile', compact('settings'));
    }

    /**
     * Menampilkan struktur perangkat desa.
     */
    public function officials(): View
    {
        $officials = Official::query()
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view('front.officials', compact('officials'));
    }

    /**
     * Menampilkan transparansi APBDes per tahun anggaran.
     */
    public function budgets(Request $request): View
    {
        $availableYears = Budget::query()
            ->select('fiscal_year')
            ->distinct()
            ->orderByDesc('fiscal_year')
            ->pluck('fiscal_year');

        $selectedYear = (int) $request->input('year', $availableYears->first() ?? date('Y'));

        $budgets = Budget::query()
            ->where('fiscal_year', $selectedYear)
            ->orderBy('type')
            ->orderBy('id')
            ->get();

        $incomes = $budgets->where('type', 'pendapatan');
        $expenses = $budgets->where('type', 'belanja');

        $totalIncomeBudget = $incomes->sum('budget_amount');
        $totalIncomeRealized = $incomes->sum('realized_amount');
        $totalExpenseBudget = $expenses->sum('budget_amount');
        $totalExpenseRealized = $expenses->sum('realized_amount');

        return view('front.apbdes', compact(
            'availableYears',
            'selectedYear',
            'incomes',
            'expenses',
            'totalIncomeBudget',
            'totalIncomeRealized',
            'totalExpenseBudget',
            'totalExpenseRealized'
        ));
    }
}
