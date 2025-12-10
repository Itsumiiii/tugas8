<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data untuk dashboard
        $totalAuctions = 24;
        $activeUsers = 156;
        $totalRevenue = 187500000; // dalam Rupiah
        $featuredAuctions = [
            [
                'id' => 1,
                'title' => 'Kain Batik Antik Solo',
                'current_bid' => 37500000,
                'end_time' => '2025-12-15 10:00:00',
                'image' => '/images/batik_antik.png'
            ],
            [
                'id' => 2,
                'title' => 'Keris Pusaka Mataram',
                'current_bid' => 48000000,
                'end_time' => '2025-12-12 14:30:00',
                'image' => '/images/keris_pusaka.png'
            ],
            [
                'id' => 3,
                'title' => 'Wayang Kulit Klasik',
                'current_bid' => 27000000,
                'end_time' => '2025-12-20 16:45:00',
                'image' => '/images/wayang_kulit.png'
            ]
        ];

        return view('dashboard', compact('totalAuctions', 'activeUsers', 'totalRevenue', 'featuredAuctions'));
    }
}