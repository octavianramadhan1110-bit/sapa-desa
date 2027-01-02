<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AmbulanceRequest;
use App\Models\Complaint;
use App\Models\LetterRequest;
use App\Models\Post;
use App\Models\Umkm;
use App\Models\VillageSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan awal Panel Admin (lengkapnya pada Fase 5).
     */
    public function index(Request $request): View
    {
        $user = $request->attributes->get('auth_user');
        $ambulanceStatus = VillageSetting::getValue('ambulance_status', 'siaga');

        $stats = [
            'pending_letters' => LetterRequest::where('status', 'pending')->count(),
            'emergency_complaints' => Complaint::where('priority', 'darurat')->whereIn('status', ['pending', 'in_progress'])->count(),
            'active_ambulances' => AmbulanceRequest::whereIn('status', ['pending', 'approved'])->count(),
            'published_umkms' => Umkm::published()->count(),
            'published_posts' => Post::published()->count(),
        ];

        return view('admin.dashboard', compact('user', 'ambulanceStatus', 'stats'));
    }
}
