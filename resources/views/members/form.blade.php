@extends('layout')
@section('title', $member->exists ? 'Edit member' : 'Daftarkan member')
@section('content')
<header class="page-head"><div><a class="back" href="{{ $member->exists ? route('members.show', $member) : route('members.index') }}">← Kembali</a><h1>@yield('title')</h1></div></header>
@if (!$member->exists && $packages->isEmpty())
    <p class="panel">Belum ada paket tersedia. <a href="{{ route('packages.index') }}">Tambah atau aktifkan paket membership</a> sebelum mendaftarkan member.</p>
@else
<form class="panel form-stack form-width" method="post" action="{{ $member->exists ? route('members.update', $member) : route('members.store') }}">
    @csrf
    @if ($member->exists) @method('PUT') @endif
    <label>Nama lengkap <input name="name" value="{{ old('name', $member->name) }}" placeholder="Nama sesuai identitas" maxlength="120" autocomplete="name" required></label>
    <label>Nomor HP <input type="tel" name="phone" value="{{ old('phone', $member->phone) }}" placeholder="081234567890" maxlength="25" autocomplete="tel" required></label>
    <label>Email akun <input type="email" name="email" value="{{ old('email', $member->email) }}" placeholder="nama@contoh.id" maxlength="255" autocomplete="email" @required(!$member->exists || $member->user_id)></label>
    <label>Kata sandi {{ $member->exists ? '(isi untuk membuat atau mengganti akun)' : '' }}<input type="password" name="password" minlength="8" autocomplete="new-password" @required(!$member->exists)></label>
    @unless ($member->exists)
        <p>Member menggunakan email dan kata sandi ini untuk masuk. Gunakan minimal 8 karakter.</p>
        <h2>Membership dan pembayaran</h2>
        <label>Paket membership
            <select name="package_id" required>
                <option value="">Pilih paket</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected(old('package_id') == $package->id)>{{ $package->name }} · {{ $package->duration_days }} hari · Rp{{ number_format($package->price, 0, ',', '.') }}</option>
                @endforeach
            </select>
        </label>
        <label>Metode pembayaran
            <select name="method" required>
                <option value="">Pilih metode</option>
                @foreach (\App\Models\Payment::METHODS as $value => $label)
                    <option value="{{ $value }}" @selected(old('method') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="payment-confirmation">
            <input type="checkbox" name="paid" value="1" required>
            Saya sudah menerima pembayaran penuh sesuai harga paket.
        </label>
    @endunless
    <button class="button primary" type="submit">{{ $member->exists ? 'Simpan perubahan' : 'Daftarkan dan aktifkan membership' }}</button>
</form>
@endif
@endsection
