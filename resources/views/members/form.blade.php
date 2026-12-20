@extends('layout')
@section('title', $member->exists ? 'Edit member' : 'Daftarkan member')
@section('content')
<header class="page-head"><div><a class="back" href="{{ $member->exists ? route('members.show', $member) : route('members.index') }}">← Kembali</a><h1>@yield('title')</h1></div></header>
<form class="panel form-stack form-width" method="post" action="{{ $member->exists ? route('members.update', $member) : route('members.store') }}">
    @csrf
    @if ($member->exists) @method('PUT') @endif
    <label>Nama lengkap <input name="name" value="{{ old('name', $member->name) }}" placeholder="Nama sesuai identitas" maxlength="120" autocomplete="name" required></label>
    <label>Nomor HP <input type="tel" name="phone" value="{{ old('phone', $member->phone) }}" placeholder="081234567890" maxlength="25" autocomplete="tel" required></label>
    <label>Email akun <input type="email" name="email" value="{{ old('email', $member->email) }}" placeholder="nama@contoh.id" maxlength="255" autocomplete="email" @required(!$member->exists || $member->user_id)></label>
    <label>Kata sandi {{ $member->exists ? '(isi untuk membuat atau mengganti akun)' : '' }}<input type="password" name="password" minlength="8" autocomplete="new-password" @required(!$member->exists)></label>
    <button class="button primary" type="submit">{{ $member->exists ? 'Simpan perubahan' : 'Daftarkan member' }}</button>
</form>
@endsection
