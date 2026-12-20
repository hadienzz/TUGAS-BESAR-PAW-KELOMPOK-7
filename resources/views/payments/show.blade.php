@extends('layout')
@section('title', 'Bukti pembayaran')
@section('content')
<header class="page-head">
    <div class="receipt-head-left">
        <a class="back-arrow-btn" href="{{ auth()->user()->isMember() ? route('dashboard') : route('members.show', $payment->member) }}" aria-label="Kembali ke profil member" title="Kembali">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </a>
        <h1>Bukti pembayaran</h1>
    </div>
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

<style>
    .receipt-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .receipt-head-left h1 {
        margin: 0;
    }

    .back-arrow-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--surface, #fcfcf7);
        border: 1px solid var(--line, #d9ded2);
        color: var(--ink, #1e261d);
        text-decoration: none;
        transition: 0.15s ease;
    }

    .back-arrow-btn:hover {
        background: var(--paper, #f4f5ee);
        border-color: var(--muted, #546050);
    }

    @media print {
        .back-arrow-btn {
            display: none;
        }
    }
</style>
@endsection