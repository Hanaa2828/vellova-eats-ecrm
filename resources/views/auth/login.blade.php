@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 p-4">
                <h3 class="fw-bold mb-1">Login Vellova Eats</h3>
                <p class="text-muted small mb-3">Masuk dengan email dan password untuk memesan serta melihat riwayat
                    transaksi.</p>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-vellova w-100 fw-semibold">Login</button>
                </form>
                <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar Member</a>
                </p>
            </div>
        </div>
    </div>
@endsection