@extends('layout')
@section('title', 'Edit paket')
@section('content')
<header class="page-head"><div><a class="back" href="{{ route('packages.index') }}">← Semua paket</a><h1>Edit paket</h1></div></header>
<form class="panel form-stack form-width" method="post" action="{{ route('packages.update', $package) }}">
    @method('PUT')
    @include('packages.fields')
    <button class="button primary" type="submit">Simpan perubahan</button>
</form>
@endsection
