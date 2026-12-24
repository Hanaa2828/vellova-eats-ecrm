@extends('layouts.app')
@section('title', 'Katalog Menu')
@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1">Katalog Menu Vellova Eats</h2>
    <p class="text-muted mb-0">Harga tetap, pilihan topping lengkap, dan informasi ketersediaan harian tanpa perlu menunggu story media sosial.</p>
</div>

<div class="row g-3">
    @foreach($products as $item)
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm border-0 menu-card">
            <img src="{{ asset($item->image ?? 'images/original.jpg') }}" class="menu-img" alt="{{ $item->name }}">
            <div class="card-body d-flex flex-column">
                <div class="mb-2">
                    @if($item->is_new_menu)
                        <span class="badge bg-warning text-dark">Menu Baru</span>
                    @endif
                    <span class="badge {{ $item->is_available ? 'bg-success' : 'bg-secondary' }}">
                        {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                    </span>
                </div>
                <h5 class="card-title fw-bold">{{ $item->name }}</h5>
                <p class="card-text text-muted small flex-grow-1">{{ $item->description }}</p>
                <p class="small mb-2"><strong>Topping:</strong> {{ $item->topping_options ?? 'Original' }}</p>
                <div class="fw-bold text-success fs-5 mb-2">Rp{{ number_format($item->price, 0, ',', '.') }}</div>
                <a href="{{ route('detail', $item->id) }}" class="btn btn-vellova w-100 btn-sm">Pilih & Pesan</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection