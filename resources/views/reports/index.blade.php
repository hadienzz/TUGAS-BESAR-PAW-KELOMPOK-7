@extends('layout')
@section('title', 'Laporan pendapatan')
@section('content')
<header class="page-head"><div><h1>Laporan pendapatan</h1><p>Dihitung dari pembayaran membership yang tercatat.</p></div></header>
<form class="panel filters" method="get" action="{{ route('reports.index') }}">
    <label>Dari tanggal <input type="date" name="from" value="{{ $range['from'] }}" required></label>
    <label>Sampai tanggal <input type="date" name="to" value="{{ $range['to'] }}" required></label>
    <button class="button primary" type="submit">Tampilkan laporan</button>
    <a href="{{ route('reports.index') }}">Bulan ini</a>
</form>
<div class="stats report-stats">
    <div><span>Total pendapatan</span><strong>Rp{{ number_format($income, 0, ',', '.') }}</strong></div>
    <div><span>Jumlah transaksi</span><strong>{{ number_format($transactionCount, 0, ',', '.') }}</strong></div>
</div>
<div class="report-grid">
    <section class="panel">
        <div class="section-head"><h2>Transaksi</h2></div>
        @include('payments.table', ['showMember' => true])
        @include('partials.pagination', ['items' => $payments])
    </section>
    <section class="panel">
        <div class="section-head">
    <h2>Transaksi</h2>

    <a href="{{ route('reports.export', $range) }}" class="button primary">
        Export CSV
    </a>
</div>
        @foreach (\App\Models\Payment::METHODS as $method => $label)
            <div class="expiry-row"><span>{{ $label }}</span><strong>Rp{{ number_format($totals->get($method)?->income ?? 0, 0, ',', '.') }}</strong></div>
        @endforeach
    </section>
</div>
@endsection
