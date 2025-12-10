@extends('layout')

@section('title', 'Profil Pengguna - Sistem Lelang')

@section('content')
<div class="profile-card">
    <div class="profile-header">
        <div class="profile-avatar">{{ substr($userName, 0, 1) }}</div>
        <div class="profile-info">
            <h2>{{ $userName }}</h2>
            <p>{{ $userEmail }}</p>
        </div>
    </div>

    <div class="dashboard-grid profile-stats-grid">
        <div class="stat-card">
            <div class="stat-title">Total Penawaran</div>
            <div class="stat-value">{{ $totalBids }}</div>
        </div>
    </div>
</div>

<div class="profile-card">
    <h2>Lelang yang Dimenangkan</h2>
    @if(count($wonAuctions) > 0)
    <ul class="history-list">
        @foreach($wonAuctions as $wonAuction)
        <li class="history-item">
            <div>
                <span class="history-bidder">{{ $wonAuction['title'] }}</span>
                <span class="history-time">Dimenangkan pada {{ $wonAuction['win_date'] }}</span>
            </div>
            <div class="history-amount">Rp {{ number_format($wonAuction['final_bid'], 0, ',', '.') }}</div>
        </li>
        @endforeach
    </ul>
    @else
    <p>Anda belum memenangkan lelang apapun.</p>
    @endif
</div>
@endsection