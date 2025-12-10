<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = [
            [
                'id' => 1,
                'name' => 'Kain Batik Antik Solo',
                'description' => 'Kain batik kuno dari Solo dengan motif tradisional Jawa. Dibuat tahun 1965 dengan pewarnaan alami.',
                'starting_price' => 22500000,
                'image' => '/images/batik_antik.png',
                'category' => 'Kain & Tekstil',
                'condition' => 'Sangat Baik'
            ],
            [
                'id' => 2,
                'name' => 'Keris Pusaka Mataram',
                'description' => 'Keris pusaka dari era Mataram dengan bilah pamor yang indah dan hulu kayu ukir.',
                'starting_price' => 37500000,
                'image' => '/images/keris_pusaka.png',
                'category' => 'Koleksi Budaya',
                'condition' => 'Baik'
            ],
            [
                'id' => 3,
                'name' => 'Wayang Kulit Klasik',
                'description' => 'Wayang kulit antik dengan lukisan tangan dan detail emas yang sangat halus.',
                'starting_price' => 18000000,
                'image' => '/images/wayang_kulit.png',
                'category' => 'Seni & Lukisan',
                'condition' => 'Seperti Baru'
            ],
            [
                'id' => 4,
                'name' => 'Lemari Jati Ukir Jepara',
                'description' => 'Lemari kayu jati antik dengan ukiran khas Jepara yang sangat detail.',
                'starting_price' => 12000000,
                'image' => '/images/lemari_jati.png',
                'category' => 'Furnitur Antik',
                'condition' => 'Sangat Baik'
            ],
            [
                'id' => 5,
                'name' => 'Gong Gamelan Perunggu',
                'description' => 'Gong gamelan perunggu antik dengan ukiran tradisional, suara yang merdu.',
                'starting_price' => 15000000,
                'image' => '/images/gamelan_gong.png',
                'category' => 'Musik Tradisional',
                'condition' => 'Baru'
            ],
            [
                'id' => 6,
                'name' => 'Kalung Emas Tradisional',
                'description' => 'Kalung emas dengan desain tradisional Jawa dan batu permata asli.',
                'starting_price' => 60000000,
                'image' => '/images/kalung_emas.png',
                'category' => 'Perhiasan',
                'condition' => 'Sangat Baik'
            ]
        ];

        $totalItems = count($items);

        return view('items', compact('items', 'totalItems'));
    }
}