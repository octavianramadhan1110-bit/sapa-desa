<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\PublicService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LetterController extends Controller
{
    /**
     * Menampilkan panduan syarat surat dan tampilan form pengajuan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));

        $services = PublicService::published()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('requirements', 'like', "%{$search}%")
                        ->orWhere('procedure', 'like', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->get();

        return view('front.letters.index', compact('services', 'search'));
    }
}
