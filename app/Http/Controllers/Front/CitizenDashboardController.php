<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AmbulanceRequest;
use App\Models\Complaint;
use App\Models\LetterRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CitizenDashboardController extends Controller
{
    /**
     * Menampilkan linimasa aktivitas layanan milik warga yang sedang login (Opsi 2C).
     */
    public function index(Request $request): View
    {
        $user = $request->attributes->get('auth_user');

        $letters = LetterRequest::query()
            ->with('publicService')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $complaints = Complaint::query()
            ->with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $ambulances = AmbulanceRequest::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $timeline = collect()
            ->merge($letters->map(fn ($item) => [
                'type' => 'surat',
                'type_label' => 'Surat Pengantar',
                'code' => $item->request_code,
                'title' => $item->publicService->title ?? 'Pengajuan Surat',
                'detail' => $item->purpose,
                'status' => $item->status,
                'note' => $item->admin_note,
                'created_at' => $item->created_at,
            ]))
            ->merge($complaints->map(fn ($item) => [
                'type' => 'aduan',
                'type_label' => 'Aduan Warga',
                'code' => $item->ticket_code,
                'title' => $item->title,
                'detail' => ($item->category->name ?? 'Umum') . ' · ' . $item->location,
                'status' => $item->status,
                'priority' => $item->priority,
                'note' => $item->admin_response,
                'created_at' => $item->created_at,
            ]))
            ->merge($ambulances->map(fn ($item) => [
                'type' => 'ambulans',
                'type_label' => 'Ambulans Terjadwal',
                'code' => $item->request_code,
                'title' => 'Pasien: ' . $item->patient_name,
                'detail' => 'Tujuan ' . $item->destination_hospital . ($item->pickup_datetime ? ' · ' . $item->pickup_datetime->format('d M Y, H:i') : ''),
                'status' => $item->status,
                'note' => $item->admin_note,
                'created_at' => $item->created_at,
            ]))
            ->sortByDesc('created_at')
            ->values();

        return view('front.citizen.dashboard', compact('user', 'timeline', 'letters', 'complaints', 'ambulances'));
    }
}
