@extends('layout')

@section('title', 'Beranda - Sistem Lelang')

@section('content')
<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-title">Total Lelang</div>
        <div class="stat-value">{{ $totalAuctions }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Pengguna Aktif</div>
        <div class="stat-value">{{ $activeUsers }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-title">Total Pendapatan</div>
        <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
</div>

<h1>Lelang Unggulan</h1>

<div class="auction-grid">
    @forelse($featuredAuctions as $auction)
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
    <p>Tidak ada lelang unggulan tersedia.</p>
    @endforelse
</div>
@endsection