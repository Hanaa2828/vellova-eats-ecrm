@extends('layouts.app')
@section('title', 'Profil & Riwayat Pelanggan')
@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 h-100">
                <h6 class="text-muted mb-1">Profil Pelanggan</h6>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <div class="small text-muted">{{ $user->email }} · {{ $user->phone }}</div>
                <div class="small mt-2">Peran: <span class="badge bg-secondary text-capitalize">{{ $user->role }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 h-100">
                <h6 class="text-muted mb-1">Total Poin Loyalitas</h6>
                <h3 class="fw-bold text-success mb-0">{{ $user->points }} Poin</h3>
                <div class="small text-muted">Level Member: <strong>{{ $user->member_level }}</strong></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3 h-100">
                <h6 class="text-muted mb-1">Total Transaksi</h6>
                <h3 class="fw-bold mb-0">{{ $orders->count() }} Pesanan</h3>
                <div class="small text-muted">Poin berlaku 6 bulan sejak diperoleh</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <h5 class="fw-bold mb-3">Riwayat Pesanan Saya</h5>
        @if($orders->isEmpty())
            <p class="text-muted mb-0">Belum ada pesanan. <a href="{{ route('menu') }}">Pesan menu sekarang</a>.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Menu & Topping</th>
                            <th>Layanan / Jam</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>
                                    @foreach($order->items as $item)
                                        <div><strong>{{ $item->product->name }}</strong> ({{ $item->topping }}) × {{ $item->quantity }}
                                        </div>
                                    @endforeach
                                </td>
                                <td>{{ $order->fulfillment_method }} @if($order->pickup_time)· {{ $order->pickup_time }}@endif</td>
                                <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $order->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection