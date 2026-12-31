<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Complaint;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\PublicService;
use App\Models\Umkm;
use App\Models\VillageSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda publik SAPA DESA.
     */
    public function index(): View
    {
        $settings = VillageSetting::query()->pluck('value', 'key')->toArray();

        $latestYear = Budget::query()->max('fiscal_year') ?? (int) date('Y');
        $yearBudgets = Budget::query()->where('fiscal_year', $latestYear)->get();

        $totalIncome = $yearBudgets->where('type', 'pendapatan')->sum('realized_amount');
        $totalExpenseBudget = $yearBudgets->where('type', 'belanja')->sum('budget_amount');
        $totalExpenseRealized = $yearBudgets->where('type', 'belanja')->sum('realized_amount');
        $budgetPercent = $totalExpenseBudget > 0
            ? (int) round(($totalExpenseRealized / $totalExpenseBudget) * 100)
            : 0;

        $totalComplaints = Complaint::query()->count();
        $resolvedComplaints = Complaint::query()->where('status', 'resolved')->count();
        $publishedServicesCount = PublicService::published()->count();

        $latestPosts = Post::published()
            ->with('category')
            ->latest()
            ->take(3)
            ->get();

        $featuredUmkms = Umkm::published()
            ->with('category')
            ->latest()
            ->take(3)
            ->get();

        $latestGalleries = Gallery::published()
            ->with('category')
            ->latest()
            ->take(4)
            ->get();

        return view('front.home', compact(
            'settings',
            'latestYear',
            'totalIncome',
            'totalExpenseRealized',
            'budgetPercent',
            'totalComplaints',
            'resolvedComplaints',
            'publishedServicesCount',
            'latestPosts',
            'featuredUmkms',
            'latestGalleries'
        ));
    }
}
