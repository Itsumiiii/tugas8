<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuctionController extends Controller
{
    public function index()
    {
        $auctions = [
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
            ],
            [
                'id' => 4,
                'title' => 'Lemari Jati Ukir Jepara',
                'current_bid' => 14250000,
                'end_time' => '2025-12-18 09:15:00',
                'image' => '/images/lemari_jati.png'
            ],
            [
                'id' => 5,
                'title' => 'Gong Gamelan Perunggu',
                'current_bid' => 18000000,
                'end_time' => '2025-12-14 17:30:00',
                'image' => '/images/gamelan_gong.png'
            ],
            [
                'id' => 6,
                'title' => 'Kalung Emas Tradisional',
                'current_bid' => 72000000,
                'end_time' => '2025-12-22 11:00:00',
                'image' => '/images/kalung_emas.png'
            ]
        ];

        $categories = [
            'Perhiasan',
            'Seni & Lukisan',
            'Musik Tradisional',
            'Furnitur Antik',
            'Koleksi Budaya',
            'Kain & Tekstil'
        ];

        return view('auctions', compact('auctions', 'categories'));
    }

    public function show($id)
    {
        $auction = [
            'id' => $id,
            'title' => 'Kain Batik Antik Solo',
            'description' => 'Kain batik kuno dari Solo dengan motif tradisional Jawa. Dibuat tahun 1965 dengan pewarnaan alami dan teknik cap yang sangat halus.',
            'current_bid' => 37500000,
            'starting_bid' => 22500000,
            'end_time' => '2025-12-15 10:00:00',
            'image' => '/images/batik_antik.png',
            'seller' => 'Budi Santoso',
            'condition' => 'Sangat Baik',
            'category' => 'Kain & Tekstil'
        ];

        $bidHistory = [
            [
                'bidder' => 'Siti Nurhaliza',
                'amount' => 30000000,
                'time' => '2025-12-10 09:30:00'
            ],
            [
                'bidder' => 'Ahmad Wijaya',
                'amount' => 33000000,
                'time' => '2025-12-10 14:15:00'
            ],
            [
                'bidder' => 'Dewi Lestari',
                'amount' => 37500000,
                'time' => '2025-12-11 11:45:00'
            ]
        ];

        return view('auction-detail', compact('auction', 'bidHistory'));
    }
}