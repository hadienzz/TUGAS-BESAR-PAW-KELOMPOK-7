@extends('layout')
@section('title', 'Membership saya')
@section('content')
<header class="member-hero">
    <div>
        <p class="eyebrow">Portal anggota</p>
        <h1>Halo, {{ $member->name }}</h1>
        <p>Semua informasi gym Anda, ada di satu tempat.</p>
    </div>
    <div class="member-hero-mark" aria-hidden="true">MF</div>
</header>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head"><div><p class="eyebrow">Status saat ini</p><h2>Membership saya</h2></div>@include('members.status')</div>
        <dl class="details">
            <div><dt>Aktif sampai</dt><dd>{{ $member->latestMembership?->ends_on->translatedFormat('j F Y') ?? 'Belum berlangganan' }}</dd></div>
            <div><dt>Check-in hari ini</dt><dd>{{ $checkedIn ? 'Sudah check-in' : 'Belum check-in' }}</dd></div>
        </dl>
        @if (!$checkedIn && \App\Models\Member::active()->whereKey($member->id)->exists())
            <form method="post" action="{{ route('member.checkin') }}">@csrf<button class="button primary" type="submit">Check-in sekarang</button></form>
        @elseif (!$checkedIn)
            <p>Membership aktif diperlukan untuk check-in.</p>
        @endif
    </section>
    <section class="panel">
        <h2>Perpanjang membership</h2>
        @if($renewals->contains(fn($renewal) => !$renewal->payment_id))
            <p>Pengajuan masih menunggu konfirmasi pembayaran dari staf.</p>
        @elseif($packages->isEmpty())
            <p>Belum ada paket yang tersedia.</p>
        @else
            <form class="form-stack" method="post" action="{{ route('renewals.store') }}">
                @csrf
                <label>Paket<select name="package_id" required><option value="">Pilih paket</option>
                    @foreach($packages as $package)
                        <option value="{{ $package->id }}" @selected(old('package_id') == $package->id)>{{ $package->name }} · {{ $package->duration_days }} hari · Rp{{ number_format($package->price,0,',','.') }}</option>
                    @endforeach
                </select></label>
                <label>Metode pembayaran<select name="method" required>
                    @foreach(\App\Models\Payment::METHODS as $value => $label)<option value="{{ $value }}" @selected(old('method') === $value)>{{ $label }}</option>@endforeach
                </select></label>
                <p>Staf akan mengonfirmasi pembayaran sebelum masa aktif bertambah.</p>
                <button type="submit" class="button primary">Ajukan perpanjangan</button>
            </form>
        @endif
    </section>
</div>
<section class="panel section-gap"><h2>Riwayat perpanjangan</h2>
    <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Paket</th><th>Status</th></tr></thead><tbody>
    @forelse($renewals as $renewal)
        <tr><td>{{ $renewal->created_at->translatedFormat('j M Y') }}</td><td>{{ $renewal->package->name }}</td><td>{{ $renewal->payment_id ? 'Dikonfirmasi' : 'Menunggu pembayaran' }}</td></tr>
    @empty<tr><td colspan="3" class="empty">Belum ada pengajuan.</td></tr>@endforelse
    </tbody></table></div>
</section>
<section class="panel section-gap"><h2>Riwayat pembayaran</h2>@include('payments.table', ['showMember' => false])</section>
<section class="panel section-gap"><h2>Riwayat check-in</h2>
    <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Waktu</th></tr></thead><tbody>
    @forelse($attendances as $attendance)<tr><td>{{ $attendance->attended_on->translatedFormat('j M Y') }}</td><td>{{ $attendance->checked_in_at->format('H:i') }}</td></tr>
    @empty<tr><td colspan="2" class="empty">Belum ada check-in.</td></tr>@endforelse
    </tbody></table></div>
    @include('partials.pagination', ['items' => $attendances])
</section>
@endsection
