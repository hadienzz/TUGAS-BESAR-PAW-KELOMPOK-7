@extends('layout')
@section('title', 'Profil gym')
@section('content')
<header class="page-head"><div><h1>Profil gym</h1><p>Identitas usaha dan layanan yang ditawarkan.</p></div></header>
<div class="dashboard-grid">
    <form class="panel form-stack" method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')
        <label>Nama gym <input name="name" value="{{ old('name', $profile->name) }}" placeholder="Nama usaha" maxlength="120" required></label>
        <label>Pemilik atau pengelola <input name="owner" value="{{ old('owner', $profile->owner) }}" placeholder="Nama pemilik atau pengelola" maxlength="120" required></label>
        <div class="field-grid">
            <label>Mulai beroperasi <input type="date" name="opened_on" value="{{ old('opened_on', $profile->opened_on?->toDateString()) }}" max="{{ today()->toDateString() }}" required></label>
            <label>Jumlah staf <input type="number" name="staff_count" value="{{ old('staff_count', $profile->staff_count) }}" placeholder="5" min="0" max="10000" required></label>
        </div>
        <label>Jam operasional <input name="operational_hours" value="{{ old('operational_hours', $profile->operational_hours) }}" placeholder="Contoh: Senin–Sabtu, 06.00–22.00" maxlength="120"></label>
        <label>Layanan gym (opsional) <textarea name="services" rows="4" maxlength="2000" placeholder="Contoh, latihan beban dan personal trainer">{{ old('services', $profile->services) }}</textarea></label>
        <button class="button primary" type="submit">Simpan profil</button>
    </form>
    <section class="panel">
        <div class="section-head"><h2>Member terdaftar</h2><a href="{{ route('members.index') }}">{{ $memberCount }} member</a></div>
        <div class="expiry-row"><span>Jam operasional</span><strong>{{ $profile->operational_hours ?: 'Belum diatur' }}</strong></div>
        <div class="section-head section-gap"><h2>Paket tersedia</h2><a href="{{ route('packages.index') }}">Kelola</a></div>
        @forelse ($packages as $package)
            <div class="expiry-row"><span>{{ $package->name }} · {{ $package->duration_days }} hari</span><strong>Rp{{ number_format($package->price, 0, ',', '.') }}</strong></div>
        @empty
            <p class="empty">Belum ada paket yang tersedia.</p>
        @endforelse
    </section>
</div>
@endsection