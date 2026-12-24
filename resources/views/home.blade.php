@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
    <div class="hero-box p-4 p-md-5 mb-4 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-light text-success mb-2">Depan FISIPOL UGM · Senin–Sabtu</span>
                <h1 class="fw-bold display-6">Es Pisang Ijo Segar, Pesan Lebih Cepat Tanpa Antre</h1>
                <p class="lead mb-4">Katalog menu tetap, pilihan ambil di stand atau antar, serta kumpulkan poin member dari setiap
                    pembelian di Vellova Eats.</p>
                <a href="{{ route('menu') }}" class="btn btn-light text-success fw-semibold me-2">Lihat Katalog Menu</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light">Daftar Member (+Bonus Poin)</a>
                @endguest
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <img src="{{ asset('images/mix.jpg') }}" class="img-fluid rounded-4 shadow" alt="Vellova Eats Mix">
            </div>
        </div>
    </div>

    <div class="promo-strip p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div><strong>Promo Member Baru:</strong> Bonus 50 poin pada pembelian pertama lewat website dan setiap Rp1.000
            bernilai 1 poin!</div>
        <a href="{{ route('menu') }}" class="btn btn-sm btn-vellova">Pesan Sekarang</a>
    </div>

    <h4 class="fw-bold mb-3">Menu Unggulan Vellova Eats</h4>
    <div class="row g-3">
        @foreach($featuredProducts as $item)
            <div class="col-md-4">
                <div class="card menu-card h-100 shadow-sm bg-white">
                    <img src="{{ asset($item->image ?? 'images/original.jpg') }}" class="menu-img" alt="{{ $item->name }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold mb-0">{{ $item->name }}</h5>
                            @if($item->is_new_menu)
                                <span class="badge bg-warning text-dark">Baru</span>
                            @endif
                        </div>
                        <p class="card-text text-muted small flex-grow-1">{{ $item->description }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold text-success fs-5">Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                            <a href="{{ route('detail', $item->id) }}" class="btn btn-vellova btn-sm">Detail & Pesan</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection