<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Menampilkan daftar Info Bansos, Berita, dan Agenda yang sudah terbit.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $categorySlug = trim((string) $request->input('category', ''));

        $categories = Category::query()
            ->where('type', 'post')
            ->orderBy('name')
            ->get();

        $posts = Post::published()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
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

        return view('front.posts.index', compact('posts', 'categories', 'search', 'categorySlug'));
    }

    /**
     * Menampilkan detail artikel Info Bansos/Agenda (404 jika masih draft).
     */
    public function show(string $slug): View
    {
        $post = Post::published()
            ->with(['category', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('front.posts.show', compact('post'));
    }
}
