@extends('layout')
@section('title', 'Bukti pembayaran')
@section('content')
<header class="page-head">
    <div><a class="back" href="{{ route('members.show', $payment->member) }}">← Profil member</a><h1>Bukti pembayaran</h1></div>
    <button class="button" type="button" onclick="window.print()">Cetak bukti</button>
</header>
<section class="panel form-width receipt">
    <div class="section-head"><h2>{{ $payment->reference }}</h2><span class="badge positive">Tercatat</span></div>
    <dl class="details">
        <div><dt>Member</dt><dd>{{ $payment->member->name }}</dd></div>
        <div><dt>Paket</dt><dd>{{ $payment->package_name }}</dd></div>
        <div><dt>Tanggal pembayaran</dt><dd>{{ $payment->paid_on->translatedFormat('j F Y') }}</dd></div>
        <div><dt>Periode aktif</dt><dd>{{ $payment->starts_on->translatedFormat('j M Y') }} – {{ $payment->ends_on->translatedFormat('j M Y') }}</dd></div>
        <div><dt>Metode</dt><dd>{{ \App\Models\Payment::METHODS[$payment->method] }}</dd></div>
        <div><dt>Dicatat oleh</dt><dd>{{ $payment->user->name }}</dd></div>
    </dl>
    <div class="receipt-total"><span>Total diterima</span><strong>Rp{{ number_format($payment->amount, 0, ',', '.') }}</strong></div>
</section>
@endsection
