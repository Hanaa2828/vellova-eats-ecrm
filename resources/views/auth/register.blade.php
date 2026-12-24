@extends('layouts.app')
@section('title', 'Registrasi Pelanggan')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 p-4">
                <h3 class="fw-bold mb-1">Daftar Akun Member</h3>
                <p class="text-muted small mb-3">Simpan riwayat pesanan dan kumpulkan poin di setiap pembelian Vellova Eats.
                </p>
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-vellova w-100 fw-semibold">Daftar Sekarang</button>
                </form>
                <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection