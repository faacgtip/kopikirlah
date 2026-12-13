@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="container" style="max-width: 540px; margin: 50px auto 80px;">
    <div class="summary-card">
        <div style="text-align:center; margin-bottom:24px;">
            <h1 style="font-family:var(--font-serif); font-size:1.9rem; color:var(--primary);">Daftar Akun Pembeli</h1>
            <p style="font-size:0.88rem; color:var(--slate);">Buat akun untuk menyimpan riwayat pesanan dan mempercepat checkout.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="filter-group">
                <label for="name">Nama Lengkap *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>

            <div class="two-col-grid" style="gap:14px;">
                <div class="filter-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="filter-group">
                    <label for="phone">Nomor HP / WA</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div class="filter-group">
                <label for="address">Alamat Pengiriman</label>
                <textarea id="address" name="address" rows="2" class="form-control">{{ old('address') }}</textarea>
            </div>

            <div class="two-col-grid" style="gap:14px;">
                <div class="filter-group">
                    <label for="password">Password (min. 6 karakter) *</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="filter-group">
                    <label for="password_confirmation">Konfirmasi Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <p style="text-align:center; font-size:0.85rem; color:var(--slate); margin-top:16px;">
            Sudah punya akun? <a href="{{ route('login') }}" style="font-weight:700;">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
