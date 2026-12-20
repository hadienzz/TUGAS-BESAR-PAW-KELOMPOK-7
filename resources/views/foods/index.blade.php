@extends('layout')
@section('title', 'Katalog makanan')
@section('content')
<header class="page-head"><div><h1>Katalog makanan</h1><p>Daftar makanan dan minuman yang dijual di gym.</p></div></header>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head">
            <h2>Daftar menu</h2>
        </div>

        <form class="form-stack" method="get" action="{{ route('foods.index') }}" style="margin-bottom:14px;">
            <div class="field-grid" style="grid-template-columns: 1.4fr 1fr auto; gap:8px; align-items:end;">
                <input
                    type="search"
                    name="q"
                    value="{{ $search ?? request('q') }}"
                    placeholder="Cari nama, kategori, atau deskripsi..."
                    aria-label="Cari menu"
                >
                <select name="category" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach (\App\Models\Food::CATEGORIES as $cat)
                        <option value="{{ $cat }}" @selected(($selectedCategory ?? request('category')) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <label>Urutkan <select name="sort">@foreach (['name'=>'Nama A–Z','price_asc'=>'Harga terendah','price_desc'=>'Harga tertinggi'] as $value => $label)<option value="{{ $value }}" @selected(request('sort') === $value)>{{ $label }}</option>@endforeach</select></label>
                <label>Status <select name="status"><option value="all">Semua</option><option value="available" @selected(request('status')==='available')>Tersedia</option><option value="unavailable" @selected(request('status')==='unavailable')>Habis</option></select></label>
                <div style="display:flex; gap:6px;">
                    <button class="button primary" type="submit">Cari</button>
                    @if (!empty($search) || !empty($selectedCategory) || request('sort') || request('status'))
                        <a class="button ghost" href="{{ route('foods.index') }}">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @include('partials.messages')
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Menu</th>
                        <th scope="col" class="numeric">Harga</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($foods as $item)
                        <tr>
                            <td>{{ $item->name }}<small>{{ $item->category }}</small></td>
                            <td class="numeric">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td><span @class(['badge', 'positive' => $item->is_available])>{{ $item->is_available ? 'Tersedia' : 'Habis' }}</span></td>
                            <td style="white-space:nowrap;">
                                @if(auth()->user()->isStaff())
                                <a class="button ghost" href="{{ route('foods.edit', $item) }}">Edit</a>
                                <button
                                    type="button"
                                    class="button ghost js-open-delete-modal"
                                    data-action="{{ route('foods.destroy', $item) }}"
                                    data-name="{{ $item->name }}"
                                >Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                @if (!empty($search) || !empty($selectedCategory) || request('sort') || request('status'))
                                    Tidak ada menu yang cocok dengan pencarian.
                                @else
                                    Belum ada menu. Tambahkan menu pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['items' => $foods])
    </section>
    @if(auth()->user()->isStaff())
    <section class="panel">
        <h2>Tambah menu</h2>
        <form class="form-stack section-gap" method="post" action="{{ route('foods.store') }}">
            @include('foods.fields')
            <button class="button primary" type="submit">Tambah menu</button>
        </form>
    </section>
    @endif
</div>

<div id="deleteFoodModal" class="food-modal" hidden role="dialog" aria-modal="true" aria-labelledby="deleteFoodTitle">
    <div class="food-modal-backdrop" data-close-modal></div>
    <div class="panel food-modal-card">
        <h3 id="deleteFoodTitle">Hapus menu</h3>
        <p id="deleteFoodText" style="margin:8px 0 16px;">Yakin mau menghapus menu ini?</p>
        <form id="deleteFoodForm" method="post" action="" style="display:flex; gap:8px; justify-content:flex-end;">
            @csrf
            @method('DELETE')
            <button type="button" class="button ghost" data-close-modal>Batal</button>
            <button type="submit" class="button primary">Ya, hapus</button>
        </form>
    </div>
</div>

<style>
    .food-modal[hidden] { display: none; }
    .food-modal {
        position: fixed;
        inset: 0;
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .food-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
    }
    .food-modal-card {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 400px;
    }
</style>

<script>
    (function () {
        const modal = document.getElementById('deleteFoodModal');
        const form = document.getElementById('deleteFoodForm');
        const text = document.getElementById('deleteFoodText');
        if (!modal || !form || !text) return;

        function openModal(action, name) {
            form.action = action;
            text.textContent = `Hapus "${name}"? Tindakan ini tidak bisa dibatalkan.`;
            modal.hidden = false;
        }

        function closeModal() {
            modal.hidden = true;
            form.action = '';
        }

        document.querySelectorAll('.js-open-delete-modal').forEach((btn) => {
            btn.addEventListener('click', () => {
                openModal(btn.dataset.action, btn.dataset.name || 'menu ini');
            });
        });

        modal.querySelectorAll('[data-close-modal]').forEach((el) => {
            el.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.hidden) closeModal();
        });
    })();
</script>
@endsection