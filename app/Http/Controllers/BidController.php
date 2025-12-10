<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BidController extends Controller
{
    public function store(Request $request)
    {
        $bidAmount = $request->input('bid_amount');
        $auctionId = $request->input('auction_id');
        if ($bidAmount <= 0) {
            return redirect()->back()->with('error', 'Bid amount must be greater than 0.');
        }
        return redirect()->back()->with('success', 'Your bid of $' . number_format($bidAmount, 2) . ' was placed successfully!');
    }
}