@extends('layout')
@section('title', $member->name)
@section('content')
<header class="page-head">
    <div><a class="back" href="{{ route('members.index') }}">← Semua member</a><h1>{{ $member->name }}</h1></div>
    <a class="button" href="{{ route('members.edit', $member) }}">Edit data</a>
</header>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head"><h2>Data member</h2>@include('members.status')</div>
        <dl class="details">
            <div><dt>Nomor HP</dt><dd>{{ $member->phone }}</dd></div>
            <div><dt>Email</dt><dd>{{ $member->email ?? '—' }}</dd></div>
            <div><dt>Tanggal terdaftar</dt><dd>{{ $member->joined_on->translatedFormat('j F Y') }}</dd></div>
            <div><dt>Akhir periode terakhir</dt><dd>{{ $member->latestMembership?->ends_on->translatedFormat('j F Y') ?? '—' }}</dd></div>
        </dl>
    </section>
    <section class="panel">
        <h2>Catat pembayaran</h2>
        @if ($packages->isEmpty())
            <p class="empty">Tambahkan atau aktifkan <a href="{{ route('packages.index') }}">paket membership</a> untuk mencatat pembayaran.</p>
        @else
            <p>Catat setelah pembayaran diterima. Jika membership masih aktif, periode baru dimulai sehari setelah periode terakhir.</p>
            <form class="form-stack" method="post" action="{{ route('payments.store', $member) }}">
                @csrf
                <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
                <label>Paket membership
                    <select name="package_id" required>
                        <option value="">Pilih paket</option>
                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" @selected((int) old('package_id') === $package->id)>{{ $package->name }} · {{ $package->duration_days }} hari · Rp{{ number_format($package->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Metode pembayaran
                    <select name="method" required>
                        <option value="">Pilih metode</option>
                        @foreach (\App\Models\Payment::METHODS as $method => $label)
                            <option value="{{ $method }}" @selected(old('method') === $method)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button primary" type="submit">Simpan pembayaran</button>
            </form>
        @endif
    </section>
</div>
<section class="panel section-gap">
    <div class="section-head"><h2>Riwayat pembayaran</h2></div>
    @include('payments.table', ['showMember' => false])
    @include('partials.pagination', ['items' => $payments])
</section>
@endsection
