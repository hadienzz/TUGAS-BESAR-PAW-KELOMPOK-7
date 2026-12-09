@extends('layout')
@section('title', 'Edit menu')
@section('content')
<header class="page-head"><div><a class="back" href="{{ route('foods.index') }}">← Semua menu</a><h1>Edit menu</h1></div></header>
<form class="panel form-stack form-width" method="post" action="{{ route('foods.update', $food) }}">
    @method('PUT')
    @include('foods.fields')
    <button class="button primary" type="submit">Simpan perubahan</button>
</form>
@endsection