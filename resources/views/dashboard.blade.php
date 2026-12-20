@extends('layout')
@section('title', 'Ringkasan')
@section('content')
<header class="page-head">
    <div>
        <p class="eyebrow">{{ today()->translatedFormat('l, j F Y') }}</p>
        <h1>{{ $profile->name ?? 'Ringkasan operasional' }}</h1>
        @if ($profile->owner)<p>Dikelola oleh {{ $profile->owner }}</p>@endif
    </div>
    @if(auth()->user()->isStaff())<a class="button primary" href="{{ route('members.create') }}">+ Daftarkan member</a>@endif
</header>
<div class="stats">
    <div><span>Total member</span><strong>{{ number_format($memberCount, 0, ',', '.') }}</strong></div>
    <div><span>Membership aktif</span><strong>{{ number_format($activeCount, 0, ',', '.') }}</strong></div>
    <div><span>Pendapatan bulan ini</span><strong>Rp{{ number_format($monthIncome, 0, ',', '.') }}</strong></div>
</div>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head"><h2>Pembayaran terakhir</h2>@if (auth()->user()->isOwner())<a href="{{ route('reports.index') }}">Lihat laporan</a>@endif</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Transaksi</th><th scope="col">Member</th><th scope="col" class="numeric">Nominal</th></tr></thead>
                <tbody>
                @forelse ($recent as $payment)
                    <tr>
                        <td><a href="{{ route('payments.show', $payment) }}">{{ $payment->reference }}</a><small>{{ $payment->paid_on->translatedFormat('j M Y') }}</small></td>
                        <td>{{ $payment->member->name }}<small>{{ $payment->package_name }}</small></td>
                        <td class="numeric">Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty">Pembayaran yang dicatat dari profil member akan muncul di sini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="panel">
        <div class="section-head"><div><h2>Segera berakhir</h2><p>Hari ini sampai 7 hari ke depan</p></div></div>
        @forelse ($expiring as $member)
            <div class="expiry-row">
                <a href="{{ route('members.show', $member) }}">{{ $member->name }}</a>
                <time datetime="{{ $member->latestMembership->ends_on->toDateString() }}">{{ $member->latestMembership->ends_on->translatedFormat('j M Y') }}</time>
            </div>
        @empty
            <p class="empty">Belum ada membership yang segera berakhir.</p>
        @endforelse
    </section>
</div>
@endsection
