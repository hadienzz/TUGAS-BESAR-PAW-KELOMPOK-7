@extends('layout')
@section('title', 'Perpanjangan membership')
@section('content')
<header class="page-head"><div><h1>Perpanjangan membership</h1><p>Pantau pengajuan dari akun member.</p></div></header>
<section class="panel">
    <form class="filters" method="get">
        <label>Cari member<input type="search" name="q" value="{{ request('q') }}" placeholder="Nama member"></label>
        <label>Status<select name="status">
            @foreach(['all'=>'Semua','pending'=>'Menunggu pembayaran','confirmed'=>'Dikonfirmasi'] as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach
        </select></label>
        <label>Urutkan<select name="sort"><option value="newest">Terbaru</option><option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option></select></label>
        <button class="button" type="submit">Terapkan</button><a class="button" href="{{ route('renewals.index') }}">Reset</a>
    </form>
    <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Member</th><th>Paket</th><th>Metode</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    @forelse($renewals as $renewal)
        <tr><td>{{ $renewal->created_at->translatedFormat('j M Y') }}</td><td><a href="{{ route('members.show', $renewal->member) }}">{{ $renewal->member->name }}</a></td><td>{{ $renewal->package->name }}<small>Rp{{ number_format($renewal->payment?->amount ?? $renewal->package->price,0,',','.') }}</small></td><td>{{ \App\Models\Payment::METHODS[$renewal->method] }}</td><td>{{ $renewal->payment_id ? 'Dikonfirmasi' : 'Menunggu pembayaran' }}</td><td>
        @if($renewal->payment_id)
            <a href="{{ route('payments.show', $renewal->payment) }}">Lihat pembayaran</a>
        @elseif(auth()->user()->isStaff())
            <form method="post" action="{{ route('renewals.confirm', $renewal) }}" onsubmit="return confirm('Pastikan pembayaran sudah diterima.')">@csrf<button class="button primary" type="submit">Konfirmasi pembayaran</button></form>
        @endif
        </td></tr>
    @empty<tr><td colspan="6" class="empty">Belum ada pengajuan yang sesuai.</td></tr>@endforelse
    </tbody></table></div>
    @include('partials.pagination', ['items' => $renewals])
</section>
@endsection
