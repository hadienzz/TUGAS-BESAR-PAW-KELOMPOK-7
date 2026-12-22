@extends('layout')
@section('title', 'Masuk')
@section('content')
<div class="login-cover">
    <div class="brand"><span class="brand-mark" aria-hidden="true"></span> Metamorgana Fitness</div>
    <p>Operasional<br>gym Anda.</p>
</div>
<div class="login-form">
    <form method="post" action="{{ route('login.store') }}" class="form-stack">
        @csrf
        <div class="login-heading">
            <p class="eyebrow">Portal anggota</p>
            <h1>Masuk</h1>
            <p>Gunakan akun Anda untuk melihat status membership, pembayaran, dan riwayat check-in.</p>
        </div>
        @include('partials.messages')
        <label>Email <input name="email" type="email" value="{{ old('email') }}" placeholder="nama@contoh.id" autocomplete="username" required></label>
        <label>Kata sandi <input name="password" type="password" autocomplete="current-password" required></label>
        <button class="button primary" type="submit">Masuk</button>
    </form>
    <p class="login-note">Belum punya akun? Minta staf gym mendaftarkan akun member Anda.</p>
</div>
@endsection
