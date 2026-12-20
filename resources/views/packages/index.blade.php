@extends('layout')
@section('title', 'Paket membership')

@section('content')

<header class="page-head">
    <div>
        <h1>Paket membership</h1>
        <p>Atur paket yang bisa dipilih saat mencatat pembayaran.</p>
    </div>
</header>

<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head">
            <h2>Daftar paket</h2>
        </div>

        @include('partials.messages')

        <form class="filters" method="get" action="{{ route('packages.index') }}">
            <label>
                Cari paket
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Nama paket"
                    maxlength="100">
            </label>

            <label>
                Status paket
                <select name="status">
                    <option value="all" @selected($status === 'all')>Semua Paket</option>
                    <option value="available" @selected($status === 'available')>Tersedia</option>
                    <option value="unavailable" @selected($status === 'unavailable')>Nonaktif</option>
                </select>
            </label>

            <label>Urutkan<select name="sort">@foreach(['duration'=>'Durasi','name'=>'Nama A–Z','price_asc'=>'Harga terendah','price_desc'=>'Harga tertinggi'] as $value=>$label)<option value="{{ $value }}" @selected(request('sort') === $value)>{{ $label }}</option>@endforeach</select></label>
            <button class="button" type="submit">Terapkan</button>

            @if ($search !== '' || $status !== 'all' || request('sort'))
                <a href="{{ route('packages.index') }}" class="button reset-filter-link">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Paket</th>
                        <th scope="col" class="numeric">Harga</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>

                <tbody>
                    @if ($packages->isEmpty())
                        <tr>
                            <td colspan="4">
                                <div class="empty-search-state">
                                    <div class="empty-search-icon" aria-hidden="true">
                                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        </svg>
                                    </div>

                                    @if ($search !== '')
                                        <strong>Paket "{{ $search }}" tidak ditemukan</strong>
                                        <p>Coba periksa kembali ejaan atau gunakan kata kunci nama paket yang lain.</p>
                                        <a href="{{ route('packages.index') }}" class="btn-reset-empty">Tampilkan semua paket</a>
                                    @elseif ($status === 'available')
                                        <strong>Tidak ada paket tersedia</strong>
                                        <p>Saat ini belum ada paket membership yang berstatus tersedia.</p>
                                        <a href="{{ route('packages.index') }}" class="btn-reset-empty">Tampilkan semua paket</a>
                                    @elseif ($status === 'unavailable')
                                        <strong>Tidak ada paket nonaktif</strong>
                                        <p>Semua paket membership saat ini masih berstatus tersedia.</p>
                                        <a href="{{ route('packages.index') }}" class="btn-reset-empty">Tampilkan semua paket</a>
                                    @else
                                        <strong>Belum ada paket membership</strong>
                                        <p>Tambahkan paket pertama melalui form di samping untuk mulai menerima pendaftaran.</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($packages as $item)
                            <tr>
                                <td>
                                    {{ $item->name }}
                                    <small>{{ $item->duration_days }} hari</small>
                                </td>

                                <td class="numeric">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span @class(['badge', 'positive' => $item->is_available])>
                                        {{ $item->is_available ? 'Tersedia' : 'Nonaktif' }}
                                    </span>
                                </td>

                                <td>
                                    @if(auth()->user()->isStaff())<div class="package-actions">
                                        <a href="{{ route('packages.edit', $item) }}"
                                           aria-label="Edit paket {{ $item->name }}">
                                            Edit
                                        </a>

                                        <button
                                            type="button"
                                            class="delete-package-button"
                                            onclick="openPackageDeleteModal(
                                                '{{ route('packages.destroy', $item) }}',
                                                @js($item->name)
                                            )">
                                            Hapus
                                        </button>
                                    </div>@endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['items' => $packages])
    </section>

    @if(auth()->user()->isStaff())
    <section class="panel">
        <h2>Tambah paket</h2>

        <form class="form-stack section-gap" method="post"
              action="{{ route('packages.store') }}">
            @include('packages.fields')

            <button class="button primary" type="submit">
                Tambah paket
            </button>
        </form>
    </section>
    @endif
</div>

<div id="packageDeleteModal" class="package-delete-modal" aria-hidden="true">
    <div class="package-delete-box" role="dialog" aria-modal="true"
         aria-labelledby="packageDeleteTitle">

        <div class="package-delete-icon">!</div>

        <h2 id="packageDeleteTitle">Hapus paket membership?</h2>

        <p>
            Kamu yakin ingin menghapus paket
            <strong id="packageDeleteName"></strong>?
            Tindakan ini tidak dapat dibatalkan.
        </p>

        <div class="package-delete-actions">
            <button type="button" class="package-cancel-button"
                    onclick="closePackageDeleteModal()">
                Batal
            </button>

            <form id="packageDeleteForm" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" class="package-confirm-button">
                    Ya, hapus
                </button>
            </form>
        </div>
    </div>
</div>

<style>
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
        max-width: 320px;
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

    .package-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .delete-package-button {
        border: none;
        background: transparent;
        color: #b04444;
        font: inherit;
        cursor: pointer;
        padding: 0;
    }

    .delete-package-button:hover {
        text-decoration: underline;
    }

    .package-delete-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0, 0, 0, 0.48);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .package-delete-modal.active {
        display: flex;
    }

    .package-delete-box {
        background: #fcfcf7;
        color: #1e261d;
        width: 100%;
        max-width: 400px;
        padding: 28px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.18);
    }

    .package-delete-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #e4ede2;
        color: #536b55;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        font-weight: bold;
        margin: 0 auto 16px;
    }

    .package-delete-box h2 {
        margin: 0 0 10px;
    }

    .package-delete-box p {
        color: #546050;
        line-height: 1.6;
    }

    .package-delete-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 24px;
    }

    .package-delete-actions button {
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
        font: inherit;
    }

    .package-cancel-button {
        background: #eef0e9;
        border: 1px solid #d9ded2;
        color: #1e261d;
    }

    .package-confirm-button {
        background: #536b55;
        color: white;
        border: 1px solid #536b55;
    }

    .package-confirm-button:hover {
        background: #405642;
    }
</style>

<script>
    function openPackageDeleteModal(action, name) {
        document.getElementById('packageDeleteForm').action = action;
        document.getElementById('packageDeleteName').textContent = name;

        const modal = document.getElementById('packageDeleteModal');
        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closePackageDeleteModal() {
        const modal = document.getElementById('packageDeleteModal');
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.getElementById('packageDeleteModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closePackageDeleteModal();
        }
    });
</script>

@endsection