@extends('layout')
@section('title', 'Check-in kehadiran')
@section('content')
<header class="page-head">
    <div>
        <p class="eyebrow">{{ today()->translatedFormat('l, j F Y') }}</p>
        <h1>Check-in kehadiran</h1>
        <p>Catat member yang datang ke gym. Hanya membership yang masih aktif yang bisa check-in.</p>
    </div>
</header>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head"><h2>Cari member</h2></div>
        <form method="get" action="{{ route('attendances.index') }}" class="filters">
            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
            <input type="hidden" name="sort" value="{{ request('sort', 'newest') }}">
            <label>Nama atau nomor HP
                <input type="search" name="q" value="{{ $search }}" placeholder="Ketik nama atau nomor HP" maxlength="100">
            </label>
            <button class="button" type="submit">Cari</button>
        </form>
        @if ($search !== '')
            <div class="table-wrap section-gap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Member</th>
                            <th scope="col">Membership</th>
                            <th scope="col"><span class="visually-hidden">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($results as $member)
                            @php($isActive = in_array($member->membership_status, ['Aktif', 'Segera Berakhir'], true))
                            @php($isCheckedIn = in_array($member->id, $checkedInTodayIds, true))
                            <tr>
                                <td>{{ $member->name }}<small>{{ $member->phone }}</small></td>
                                <td>@include('members.status')</td>
                                <td>
                                    @if ($isCheckedIn)
                                        <span class="badge positive">Sudah check-in</span>
                                    @elseif ($isActive && auth()->user()->isOwner())
                                        <span class="badge positive">Belum check-in</span>
                                    @elseif ($isActive && auth()->user()->isStaff())
                                        <form method="post" action="{{ route('attendances.store') }}">
                                            @csrf
                                            <input type="hidden" name="member_id" value="{{ $member->id }}">
                                            <button class="button primary" type="submit">Check-in</button>
                                        </form>
                                    @else
                                        <span class="badge ended">Tidak bisa check-in</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty">Tidak ada member yang cocok dengan pencarian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </section>
    <section class="panel">
        <div class="section-head"><h2>Hari ini</h2></div>
        <div class="stats report-stats">
            <div><span>Sudah check-in</span><strong>{{ number_format($todayCount, 0, ',', '.') }}</strong></div>
        </div>
        <p>Check-in dihitung sekali per member setiap hari. Salah catat? Batalkan dari daftar di bawah selama masih di hari yang sama.</p>
    </section>
</div>
<section class="panel section-gap">
    <div class="section-head">
        <div><h2>Riwayat kehadiran</h2><p>{{ $date->translatedFormat('j F Y') }}</p></div>
    </div>
    <form method="get" action="{{ route('attendances.index') }}" class="filters">
        <label>Cari member<input type="search" name="q" value="{{ $search }}" placeholder="Nama atau nomor HP"></label>
        <label>Tanggal
            <input type="date" name="date" value="{{ $date->toDateString() }}" max="{{ today()->toDateString() }}">
        </label>
        <label>Urutkan <select name="sort">@foreach (['newest'=>'Terbaru','oldest'=>'Terlama'] as $value => $label)<option value="{{ $value }}" @selected(request('sort') === $value)>{{ $label }}</option>@endforeach</select></label>
        <button class="button" type="submit">Tampilkan</button>
    </form>
    <div class="table-wrap section-gap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Waktu</th>
                    <th scope="col">Member</th>
                    <th scope="col">Membership</th>
                    <th scope="col">Dicatat oleh</th>
                    <th scope="col"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($attendances as $attendance)
                    <tr>
                        <td><time datetime="{{ $attendance->checked_in_at->toIso8601String() }}">{{ $attendance->checked_in_at->format('H:i') }}</time></td>
                        <td>{{ $attendance->member->name }}<small>{{ $attendance->member->phone }}</small></td>
                        <td>@include('members.status', ['member' => $attendance->member])</td>
                        <td>{{ $attendance->user->name }}</td>
                        <td>
                            @if ($attendance->attended_on->isToday() && auth()->user()->isStaff())
                                <form method="post" action="{{ route('attendances.destroy', $attendance) }}" style="display:inline" onsubmit="return confirm('Batalkan check-in {{ e($attendance->member->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada check-in pada tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['items' => $attendances])
</section>
@endsection