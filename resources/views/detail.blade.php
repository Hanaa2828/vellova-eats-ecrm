@extends('layouts.app')
@section('title', $product->name)
@section('content')
    <a href="{{ route('menu') }}" class="btn btn-outline-secondary btn-sm mb-3">← Kembali ke Katalog</a>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 p-4 h-100">
                <img src="{{ asset($product->image ?? 'images/original.jpg') }}" alt="{{ $product->name }}"
                    style="width: 100%; height: 300px; object-fit: cover; border-radius: .85rem; margin-bottom: 1rem;">
                <div class="mb-2">
                    @if($product->is_new_menu)<span class="badge bg-warning text-dark">Menu Baru</span>@endif
                    <span class="badge bg-success">{{ $product->is_available ? 'Tersedia' : 'Habis' }}</span>
                </div>
                <h2 class="fw-bold">{{ $product->name }}</h2>
                <h4 class="text-success fw-bold mb-3">Rp{{ number_format($product->price, 0, ',', '.') }}</h4>
                <p class="text-muted">{{ $product->description }}</p>
                <p class="small"><strong>Pilihan Topping:</strong> {{ $product->topping_options ?? 'Original' }}</p>

                @if($product->price == 18000)
                    <div class="alert alert-warning mt-3 mb-0">
                        <strong>Biar makin mantap:</strong> Tambah topping <strong>es krim</strong> atau
                        <strong>durian</strong> hanya <strong>Rp5.000</strong> (total jadi Rp23.000)!
                    </div>
                @elseif($recommendation)
                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>Coba juga:</strong> {{ $recommendation->name }} —
                        Rp{{ number_format($recommendation->price, 0, ',', '.') }}
                        (<a href="{{ route('detail', $recommendation->id) }}">Lihat menu</a>)
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="fw-bold mb-3">Form Pemesanan</h5>
                @auth
                    <form action="{{ route('order.store', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih Topping</label>
                            <select name="topping" class="form-select">
                                @if($product->price == 18000)
                                    <option value="Original">Original (Rp18.000)</option>
                                    <option value="Es Krim">Tambah Es Krim (+Rp5.000)</option>
                                    <option value="Durian">Tambah Durian (+Rp5.000)</option>
                                @else
                                    <option value="{{ $product->topping_options }}">{{ $product->topping_options ?? 'Sesuai Menu' }}
                                    </option>
                                @endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Porsi</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="50" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Metode Layanan</label>
                            <select name="fulfillment_method" class="form-select" required>
                                <option value="Ambil">Ambil di Stand (Depan FISIPOL UGM)</option>
                                <option value="Antar">Diantar</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jam Ambil (opsional untuk kurangi antre)</label>
                            <input type="time" name="pickup_time" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat Pengantaran (isi jika pilih Diantar)</label>
                            <textarea name="delivery_address" class="form-control" rows="2"
                                placeholder="Contoh: Fakultas / Kos dekat UGM"></textarea>
                        </div>
                        <button type="submit" class="btn btn-vellova w-100 fw-semibold">Konfirmasi Pesanan</button>
                    </form>
                @else
                    <p class="text-muted">Silakan login terlebih dahulu agar pesanan dan poin member tercatat di akunmu.</p>
                    <a href="{{ route('login') }}" class="btn btn-vellova w-100 mb-2">Login untuk Memesan</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-success w-100">Daftar Akun Baru</a>
                @endauth
            </div>
        </div>
    </div>
@endsection