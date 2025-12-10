<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserProfileController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions');
Route::get('/auctions/{id}', [AuctionController::class, 'show'])->name('auction.detail');
Route::get('/items', [ItemController::class, 'index'])->name('items');
Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
Route::post('/bid', [BidController::class, 'store'])->name('bid.store');
