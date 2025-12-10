@extends('layout')

@section('title', 'Lelang - Sistem Lelang')

@section('content')
<h1>Lelang Berjalan</h1>

<div class="auction-grid">
    @forelse($auctions as $auction)
    <div class="auction-card">
        <img src="{{ $auction['image'] }}" alt="{{ $auction['title'] }}" class="auction-image">
        <div class="auction-content">
            <h3 class="auction-title">{{ $auction['title'] }}</h3>
            <div class="auction-bid">Penawaran Saat Ini: Rp {{ number_format($auction['current_bid'], 0, ',', '.') }}</div>
            <div class="countdown">
                <i class="fas fa-clock"></i>
                <span class="countdown-time">
                    <span class="countdown-timer" data-end-time="{{ $auction['end_time'] }}"></span>
                </span>
            </div>
            <a href="{{ route('auction.detail', ['id' => $auction['id']]) }}" class="btn-primary view-details-btn">Lihat Detail</a>
        </div>
    </div>
    @empty
    <p>Tidak ada lelang tersedia.</p>
    @endforelse
</div>
@endsection