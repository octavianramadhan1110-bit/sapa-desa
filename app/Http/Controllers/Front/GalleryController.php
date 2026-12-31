<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Menampilkan galeri foto desa termasuk kategori Bukti Pengerjaan.
     */
    public function index(Request $request): View
    {
        $categorySlug = trim((string) $request->input('category', ''));

        $categories = Category::query()
            ->where('type', 'gallery')
            ->orderBy('name')
            ->get();

        $galleries = Gallery::published()
            ->with('category')
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('front.galleries.index', compact('galleries', 'categories', 'categorySlug'));
    }
}
