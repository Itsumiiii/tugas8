@extends('layout')

@section('title', 'Barang - Sistem Lelang')

@section('content')
<h1>Barang untuk Lelang</h1>

<div class="items-header">
    <div class="item-meta items-count">
        <div>Total Barang: {{ $totalItems }}</div>
    </div>
</div>

<div class="auction-grid">
    @forelse($items as $item)
    <div class="item-card">
        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="item-image">
        <div class="item-content">
            <h3 class="item-name">{{ $item['name'] }}</h3>
            <p class="item-description">{{ $item['description'] }}</p>
            <div class="item-price">Harga Awal: Rp {{ number_format($item['starting_price'], 0, ',', '.') }}</div>
            <div class="item-meta">
                <span>{{ $item['category'] }}</span>
                <span>{{ $item['condition'] }}</span>
            </div>
            <a href="#" class="btn-primary view-details-btn">Lihat Detail</a>
        </div>
    </div>
    @empty
    <p>Tidak ada barang tersedia.</p>
    @endforelse
</div>
@endsection