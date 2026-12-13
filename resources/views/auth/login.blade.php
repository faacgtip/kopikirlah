@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="container" style="max-width: 480px; margin: 50px auto 80px;">
    <div class="summary-card">
        <div style="text-align:center; margin-bottom:24px;">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo KopiKirLah" style="height:64px; width:64px; border-radius:50%; border:2px solid var(--primary); margin-bottom:10px;">
            <h1 style="font-family:var(--font-serif); font-size:1.9rem; color:var(--primary);">Masuk ke KopiKirLah</h1>
            <p style="font-size:0.88rem; color:var(--slate);">Akses akun Pembeli atau Administrator Agroindustri.</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf
            <div class="filter-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="nama@email.com">
            </div>

            <div class="filter-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; font-size:0.85rem;">
                <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                    <input type="checkbox" name="remember" value="1"> Ingat saya
                </label>
                <a href="{{ route('register') }}" style="font-weight:600;">Daftar akun pembeli &rarr;</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </form>

        <div style="margin-top:22px; padding:12px 14px; background:var(--cream-lighter); border:1px solid var(--cream); border-radius:var(--radius-sm); font-size:0.8rem; color:var(--medium-brown);">
            <strong>Akun Bawaan Seeder:</strong><br>
            Admin: <code>admin@kopikirlah.id</code> / <code>admin123</code><br>
            Pembeli: <code>pembeli@kopikirlah.id</code> / <code>pembeli123</code>
        </div>
    </div>
</div>
@endsection
