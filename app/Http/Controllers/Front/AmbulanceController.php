<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\VillageSetting;
use Illuminate\View\View;

class AmbulanceController extends Controller
{
    /**
     * Menampilkan layanan ambulans 2 jalur (Darurat & Terjadwal).
     */
    public function index(): View
    {
        $settings = VillageSetting::query()->pluck('value', 'key')->toArray();

        return view('front.ambulance.index', compact('settings'));
    }
}
