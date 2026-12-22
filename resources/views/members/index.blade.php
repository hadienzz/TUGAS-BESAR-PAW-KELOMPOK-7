@extends('layout')
@section('title', 'Member')

@section('content')

<header class="page-head">
    <div>
        <h1>Member</h1>
        <p>{{ $members->total() }} {{ $search !== '' ? 'hasil pencarian' : 'member terdaftar' }}</p>
    </div>

    @if(auth()->user()->isStaff())
    <a class="button primary" href="{{ route('members.create') }}">
        + Daftarkan member
    </a>
    @endif
</header>

<div class="member-status-grid">
    <a href="{{ route('members.index', ['q' => $search, 'sort' => request('sort'), 'status' => 'all']) }}"
       class="member-status-card {{ $status === 'all' ? 'selected' : '' }}">
        <span>Semua Member</span>
        <strong>{{ $counts['all'] }}</strong>
    </a>

    <a href="{{ route('members.index', ['q' => $search, 'sort' => request('sort'), 'status' => 'active']) }}"
       class="member-status-card {{ $status === 'active' ? 'selected' : '' }}">
        <span>Member Aktif</span>
        <strong>{{ $counts['active'] }}</strong>
    </a>

    <a href="{{ route('members.index', ['q' => $search, 'sort' => request('sort'), 'status' => 'expired']) }}"
       class="member-status-card {{ $status === 'expired' ? 'selected' : '' }}">
        <span>Membership Berakhir</span>
        <strong>{{ $counts['expired'] }}</strong>
    </a>

    <a href="{{ route('members.index', ['q' => $search, 'sort' => request('sort'), 'status' => 'unsubscribed']) }}"
       class="member-status-card {{ $status === 'unsubscribed' ? 'selected' : '' }}">
        <span>Belum Berlangganan</span>
        <strong>{{ $counts['unsubscribed'] }}</strong>
    </a>
</div>

<section class="panel">

    <form class="filters" method="get" action="{{ route('members.index') }}">
        <label>
            Cari member
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Nama, nomor HP, atau email"
                maxlength="100">
        </label>

        <label>
            Status membership
            <select name="status">
                <option value="all" @selected($status === 'all')>Semua Member</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="expired" @selected($status === 'expired')>Berakhir</option>
                <option value="unsubscribed" @selected($status === 'unsubscribed')>Belum Berlangganan</option>
            </select>
        </label>

        <label>Urutkan <select name="sort">@foreach (['newest'=>'Terbaru','oldest'=>'Terlama','name_asc'=>'Nama A–Z','name_desc'=>'Nama Z–A'] as $value => $label)<option value="{{ $value }}" @selected(request('sort') === $value)>{{ $label }}</option>@endforeach</select></label>
        <button class="button" type="submit">Terapkan</button>

        @if ($search !== '' || $status !== 'all' || request('sort'))
            <a href="{{ route('members.index') }}" class="button reset-filter-link">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Nomor HP</th>
                    <th scope="col">Terdaftar</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aktif sampai</th>
                    <th scope="col">Kelola</th>
                </tr>
            </thead>

            <tbody>
                @if ($members->isEmpty())
                    <tr>
                        <td colspan="6">
                            <div class="empty-search-state">
                                <div class="empty-search-icon" aria-hidden="true">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </div>

                                @if ($search !== '')
                                    <strong>Member "{{ $search }}" tidak ditemukan</strong>
                                    <p>Coba periksa kembali nama, nomor HP, atau email yang dicari.</p>
                                    <a href="{{ route('members.index') }}" class="btn-reset-empty">Tampilkan semua member</a>
                                @elseif ($status === 'active')
                                    <strong>Belum ada member aktif</strong>
                                    <p>Saat ini belum ada member dengan masa aktif membership yang berjalan.</p>
                                    <a href="{{ route('members.index') }}" class="btn-reset-empty">Tampilkan semua member</a>
                                @elseif ($status === 'expired')
                                    <strong>Belum ada membership berakhir</strong>
                                    <p>Saat ini belum ada member yang masa membership-nya sudah lewat.</p>
                                    <a href="{{ route('members.index') }}" class="btn-reset-empty">Tampilkan semua member</a>
                                @elseif ($status === 'unsubscribed')
                                    <strong>Semua member sudah berlangganan</strong>
                                    <p>Seluruh member yang terdaftar sudah memiliki riwayat pembayaran.</p>
                                    <a href="{{ route('members.index') }}" class="btn-reset-empty">Tampilkan semua member</a>
                                @else
                                    <strong>Belum ada member terdaftar</strong>
                                    <p>Daftarkan member pertama untuk mulai mencatat membership.</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @else
                    @foreach ($members as $member)
                        <tr>
                            <td>
                                <a href="{{ route('members.show', $member) }}">
                                    {{ $member->name }}
                                </a>
                            </td>
                            <td>{{ $member->phone }}</td>
                            <td>{{ $member->joined_on->translatedFormat('j M Y') }}</td>
                            <td>@include('members.status')</td>
                            <td>{{ $member->latestMembership?->ends_on?->translatedFormat('j M Y') ?? '—' }}</td>
                            <td>
                                @if(auth()->user()->isStaff())
                                <button type="button"
                                        class="delete-member-button"
                                        onclick="bukaModalHapus('{{ route('members.destroy', $member) }}', @js($member->name))">
                                    Hapus
                                </button>
                                @else <a href="{{ route('members.show', $member) }}">Lihat</a> @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['items' => $members])

</section>

<div id="modalHapus" class="modal-backdrop" style="display: none;">
    <div class="modal-box">
        <h3>Konfirmasi Hapus</h3>
        <p>Yakin ingin menghapus data member <strong id="namaMemberHapus"></strong>? </p>

        <form id="formHapusMember" method="POST" class="modal-actions">
            @csrf
            @method('DELETE')
            <button type="button" class="btn-batal-mini" onclick="tutupModalHapus()">Batal</button>
            <button type="submit" class="btn-konfirmasi-hapus">Ya, Hapus</button>
        </form>
    </div>
</div>

<style>
    .member-status-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .member-status-card {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 18px;
        background: var(--surface, #fcfcf7);
        border: 1px solid var(--line, #d9ded2);
        border-radius: 12px;
        color: var(--ink, #1e261d);
        text-decoration: none;
        transition: 0.2s ease;
    }

    .member-status-card:hover,
    .member-status-card.selected {
        border-color: var(--link, #536b55);
        background: var(--paper, #f4f5ee);
    }

    .member-status-card span {
        font-size: 13px;
        color: var(--muted, #546050);
    }

    .member-status-card strong {
        font-size: 28px;
        font-weight: 700;
    }

    .filters {
        align-items: flex-end;
    }

    .reset-filter-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        align-self: flex-end;
        transform: translateY(9px);
        text-decoration: none;
    }

    .empty-search-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 36px 20px;
        color: var(--muted, #546050);
    }

    .empty-search-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #eef3ec;
        color: #536b55;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .empty-search-state strong {
        font-size: 15px;
        color: var(--ink, #1e261d);
        margin-bottom: 6px;
    }

    .empty-search-state p {
        font-size: 13.5px;
        max-width: 340px;
        margin: 0 0 16px;
        line-height: 1.5;
    }

    .btn-reset-empty {
        display: inline-block;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 500;
        color: #536b55;
        background: #f4f7f2;
        border: 1px solid #cfd8cb;
        border-radius: 8px;
        text-decoration: none;
        transition: 0.15s ease;
    }

    .btn-reset-empty:hover {
        background: #e6ede3;
    }

    .delete-member-button {
        border: none;
        background: transparent;
        color: #b04444;
        font: inherit;
        cursor: pointer;
        padding: 0;
    }

    .delete-member-button:hover {
        text-decoration: underline;
    }

    .btn-batal-mini {
        padding: 8px 14px;
        font-size: 13px;
        color: var(--ink, #1e261d);
        background: var(--paper, #f4f5ee);
        border: 1px solid var(--line, #d9ded2);
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-konfirmasi-hapus {
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 500;
        color: #fff;
        background: #b83232;
        border: 1px solid #b83232;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-konfirmasi-hapus:hover {
        background: #9c2626;
    }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(30, 38, 29, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 999;
        padding: 16px;
    }

    .modal-box {
        background: var(--surface, #fcfcf7);
        border: 1px solid var(--line, #d9ded2);
        border-radius: 12px;
        padding: 22px;
        max-width: 400px;
        width: 100%;
    }

    .modal-box h3 {
        margin-top: 0;
        margin-bottom: 8px;
    }

    .modal-box p {
        margin-bottom: 18px;
        color: var(--muted, #546050);
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    @media (max-width: 700px) {
        .member-status-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>

<script>
    function bukaModalHapus(actionUrl, memberName) {
        document.getElementById('formHapusMember').action = actionUrl;
        document.getElementById('namaMemberHapus').textContent = memberName;
        document.getElementById('modalHapus').style.display = 'flex';
    }

    function tutupModalHapus() {
        document.getElementById('modalHapus').style.display = 'none';
    }
</script>

@endsection