@extends('layout')
@section('title', 'Katalog makanan')
@section('content')
<header class="page-head"><div><h1>Katalog makanan</h1><p>Daftar makanan dan minuman yang dijual di gym.</p></div></header>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head"><h2>Daftar menu</h2></div>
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
                            <td>
                                <a href="{{ route('foods.edit', $item) }}">Edit</a>
                                <form method="post" action="{{ route('foods.destroy', $item) }}" style="display:inline" onsubmit="return confirm('Hapus {{ e($item->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada menu. Tambahkan menu pertama.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['items' => $foods])
    </section>
    <section class="panel">
        <h2>Tambah menu</h2>
        <form class="form-stack section-gap" method="post" action="{{ route('foods.store') }}">
            @include('foods.fields')
            <button class="button primary" type="submit">Tambah menu</button>
        </form>
    </section>
</div>
@endsection