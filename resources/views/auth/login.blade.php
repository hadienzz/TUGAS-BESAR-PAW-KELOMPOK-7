@extends('layout')
@section('title', 'Masuk')
@section('content')
<div class="login-cover">
    <div class="brand"><span class="brand-mark" aria-hidden="true"></span> Ruang<span>Gym</span></div>
    <p>Operasional<br>gym Anda.</p>
</div>
<div class="login-form">
    <form method="post" action="{{ route('login.store') }}" class="form-stack">
        @csrf
        <h1>Masuk</h1>
        @include('partials.messages')
        <label>Email <input name="email" type="email" value="{{ old('email') }}" placeholder="pengelola@contoh.id" autocomplete="username" required></label>
        <label>Kata sandi <input name="password" type="password" autocomplete="current-password" required></label>
        <button class="button primary" type="submit">Masuk</button>
    </form>
</div>
@endsection
