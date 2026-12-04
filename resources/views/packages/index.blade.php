@extends('layout')
@section('title', 'Paket membership')
@section('content')
<header class="page-head"><div><h1>Paket membership</h1><p>Atur paket yang bisa dipilih saat mencatat pembayaran.</p></div></header>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head"><h2>Daftar paket</h2></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Paket</th><th scope="col" class="numeric">Harga</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                @forelse ($packages as $item)
                    <tr>
                        <td>{{ $item->name }}<small>{{ $item->duration_days }} hari</small></td>
                        <td class="numeric">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td><span @class(['badge', 'positive' => $item->is_available])>{{ $item->is_available ? 'Tersedia' : 'Nonaktif' }}</span></td>
                        <td><a href="{{ route('packages.edit', $item) }}" aria-label="Edit paket {{ $item->name }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Tambahkan paket pertama untuk mulai menerima pendaftaran membership.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['items' => $packages])
    </section>
    <section class="panel">
        <h2>Tambah paket</h2>
        <form class="form-stack section-gap" method="post" action="{{ route('packages.store') }}">
            @include('packages.fields')
            <button class="button primary" type="submit">Tambah paket</button>
        </form>
    </section>
</div>
@endsection
