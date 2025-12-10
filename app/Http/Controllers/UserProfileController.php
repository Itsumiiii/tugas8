<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function index()
    {
        $userName = 'Budi Santoso';
        $userEmail = 'budi.santoso@email.com';
        $totalBids = 24;
        $wonAuctions = [
            [
                'id' => 1,
                'title' => 'Lemari Jati Ukir Jepara',
                'final_bid' => 14250000,
                'win_date' => '2025-11-30'
            ],
            [
                'id' => 2,
                'title' => 'Wayang Kulit Klasik',
                'final_bid' => 4800000,
                'win_date' => '2025-11-15'
            ]
        ];

        return view('user-profile', compact('userName', 'userEmail', 'totalBids', 'wonAuctions'));
    }
}