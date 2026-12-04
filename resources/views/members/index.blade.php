@extends('layout')
@section('title', 'Member')
@section('content')
<header class="page-head">
    <div><h1>Member</h1><p>{{ $members->total() }} {{ $search !== '' ? 'hasil pencarian' : 'member terdaftar' }}</p></div>
    <a class="button primary" href="{{ route('members.create') }}">+ Daftarkan member</a>
</header>
<section class="panel">
    <form class="filters" method="get" action="{{ route('members.index') }}">
        <label>Cari member <input type="search" name="q" value="{{ $search }}" placeholder="Nama, nomor HP, atau email" maxlength="100"></label>
        <button class="button" type="submit">Cari</button>
        @if ($search !== '')<a href="{{ route('members.index') }}">Reset</a>@endif
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th scope="col">Nama</th><th scope="col">Nomor HP</th><th scope="col">Terdaftar</th><th scope="col">Status</th><th scope="col">Aktif sampai</th></tr></thead>
            <tbody>
            @forelse ($members as $member)
                <tr>
                    <td><a href="{{ route('members.show', $member) }}">{{ $member->name }}</a></td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->joined_on->translatedFormat('j M Y') }}</td>
                    <td>@include('members.status')</td>
                    <td>{{ $member->latestMembership?->ends_on->translatedFormat('j M Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">{{ $search !== '' ? 'Member tidak ditemukan. Coba kata kunci lain.' : 'Daftarkan member pertama untuk mulai mencatat membership.' }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['items' => $members])
</section>
@endsection
