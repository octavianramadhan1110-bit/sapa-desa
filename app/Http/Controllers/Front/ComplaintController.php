<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    /**
     * Menampilkan rekap publik aduan (nama pelapor disamarkan) dan tampilan form aduan.
     */
    public function index(Request $request): View
    {
        $priority = trim((string) $request->input('priority', ''));
        $status = trim((string) $request->input('status', ''));

        $categories = Category::query()
            ->where('type', 'complaint')
            ->orderBy('name')
            ->get();

        $complaints = Complaint::query()
            ->with(['category', 'user'])
            ->when($priority !== '', fn ($q) => $q->where('priority', $priority))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('front.complaints.index', compact('complaints', 'categories', 'priority', 'status'));
    }
}
