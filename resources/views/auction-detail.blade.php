@extends('layout')
@section('title', $auction['title'] . ' - Sistem Lelang')
@section('content')
<div class="auction-detail-container">
    <div class="auction-card auction-detail-card">
        <img src="{{ $auction['image'] }}" alt="{{ $auction['title'] }}" class="auction-image">
        <div class="auction-content">
            <h1 class="auction-title">{{ $auction['title'] }}</h1>
            <p>{{ $auction['description'] }}</p>

            <div class="item-meta">
                <div>Kategori: {{ $auction['category'] }}</div>
                <div>Kondisi: {{ $auction['condition'] }}</div>
            </div>

            <div class="auction-stats">
                <div class="stats-container">
                    <div>
                        <div>Harga Awal: <strong>Rp {{ number_format($auction['starting_bid'], 0, ',', '.') }}</strong></div>
                        <div>Penawaran Saat Ini: <span class="auction-bid">Rp {{ number_format($auction['current_bid'], 0, ',', '.') }}</span></div>
                    </div>
                    <div class="countdown">
                        <i class="fas fa-clock"></i>
                        <span class="countdown-time">
                            <span class="countdown-timer" data-end-time="{{ $auction['end_time'] }}"></span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="bid-form">
                <form action="{{ route('bid.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="auction_id" value="{{ $auction['id'] }}">
                    <label for="bid_amount">Ajukan Penawaran Anda:</label>
                    <input type="number" id="bid_amount" name="bid_amount" step="1000" min="{{ $auction['current_bid'] + 100000 }}" placeholder="Masukkan jumlah penawaran" required>
                    <button type="submit">Kirim Penawaran</button>
                </form>
            </div>
        </div>
    </div>

    <div class="bid-history">
        <h2>Riwayat Penawaran</h2>
        <ul class="history-list">
            @forelse($bidHistory as $bid)
            <li class="history-item">
                <div>
                    <span class="history-bidder">{{ $bid['bidder'] }}</span>
                    <span class="history-time">{{ $bid['time'] }}</span>
                </div>
                <div class="history-amount">Rp {{ number_format($bid['amount'], 0, ',', '.') }}</div>
            </li>
            @empty
            <li>Belum ada penawaran.</li>
            @endforelse
        </ul>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-error">{{ session('error') }}</div>
@endif
@endsection