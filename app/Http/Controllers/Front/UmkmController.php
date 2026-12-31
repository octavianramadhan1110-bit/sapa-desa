<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmController extends Controller
{
    /**
     * Menampilkan direktori UMKM warga yang sudah terbit.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $categorySlug = trim((string) $request->input('category', ''));

        $categories = Category::query()
            ->where('type', 'umkm')
            ->orderBy('name')
            ->get();

        $umkms = Umkm::published()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('business_name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('dusun_address', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('front.umkms.index', compact('umkms', 'categories', 'search', 'categorySlug'));
    }
}
