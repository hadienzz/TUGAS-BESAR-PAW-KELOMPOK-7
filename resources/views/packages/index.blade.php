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
                    @forelse ($packages as $item)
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
                                <div class="package-actions">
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
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Tambahkan paket pertama untuk mulai menerima pendaftaran membership.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.pagination', ['items' => $packages])
    </section>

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
</div>

{{-- Popup konfirmasi hapus --}}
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
