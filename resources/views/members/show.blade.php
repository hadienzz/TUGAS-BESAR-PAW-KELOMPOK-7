@extends('layout')
@section('title', $member->name)
@section('content')
<header class="page-head">
    <div class="member-head-left">
        <a class="back-arrow-btn" href="{{ route('members.index') }}" aria-label="Kembali ke daftar member" title="Kembali">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </a>
        <h1>{{ $member->name }}</h1>
    </div>
    @if(auth()->user()->isStaff())<a class="button" href="{{ route('members.edit', $member) }}">Edit data</a>@endif
</header>
<div class="dashboard-grid">
    <section class="panel">
        <div class="section-head"><h2>Data member</h2>@include('members.status')</div>
        <dl class="details">
            <div><dt>Nomor HP</dt><dd>{{ $member->phone }}</dd></div>
            <div><dt>Email</dt><dd>{{ $member->email ?? '—' }}</dd></div>
            <div><dt>Tanggal terdaftar</dt><dd>{{ $member->joined_on->translatedFormat('j F Y') }}</dd></div>
        </dl>
        <div class="membership-period">
            <div class="membership-period-head">
                <div>
                    <span>Periode membership</span>
                    <strong>{{ $member->membership_status }}</strong>
                </div>
                @include('members.status')
            </div>
            @if ($member->latestMembership)
                <div class="membership-dates">
                    <div>
                        <span>Aktif dari</span>
                        <time datetime="{{ $member->latestMembership->starts_on->toDateString() }}">
                            {{ $member->latestMembership->starts_on->translatedFormat('j F Y') }}
                        </time>
                    </div>
                    <div class="membership-date-arrow" aria-hidden="true">→</div>
                    <div>
                        <span>Sampai</span>
                        <time datetime="{{ $member->latestMembership->ends_on->toDateString() }}">
                            {{ $member->latestMembership->ends_on->translatedFormat('j F Y') }}
                        </time>
                    </div>
                </div>
            @else
                <p class="membership-empty">Member belum memiliki periode membership aktif.</p>
            @endif
        </div>
    </section>
    @if(auth()->user()->isStaff())
    <section class="panel">
        <h2>Catat pembayaran</h2>
        @if ($packages->isEmpty())
            <p class="empty">@if (auth()->user()->isOwner()) Tambahkan atau aktifkan <a href="{{ route('packages.index') }}">paket membership</a> untuk mencatat pembayaran. @else Tambahkan paket membership terlebih dahulu. @endif</p>
        @else
            <p>Catat setelah pembayaran diterima. Jika membership masih aktif, periode baru dimulai sehari setelah periode terakhir.</p>
            <form class="form-stack" method="post" action="{{ route('payments.store', $member) }}">
                @csrf
                <input type="hidden" name="request_id" value="{{ old('request_id', $requestId) }}">
                <label>Paket membership
                    <select name="package_id" required>
                        <option value="">Pilih paket</option>
                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" @selected((int) old('package_id') === $package->id)>{{ $package->name }} · {{ $package->duration_days }} hari · Rp{{ number_format($package->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Metode pembayaran
                    <select name="method" required>
                        <option value="">Pilih metode</option>
                        @foreach (\App\Models\Payment::METHODS as $method => $label)
                            <option value="{{ $method }}" @selected(old('method') === $method)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button primary" type="submit">Simpan pembayaran</button>
            </form>
        @endif
    </section>
    @endif
</div>
<section class="panel section-gap">
    <div class="section-head"><h2>Riwayat pembayaran</h2></div>
    @include('payments.table', ['showMember' => false])
    @include('partials.pagination', ['items' => $payments])
</section>

<style>
    .member-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .member-head-left h1 {
        margin: 0;
    }

    .back-arrow-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--surface, #fcfcf7);
        border: 1px solid var(--line, #d9ded2);
        color: var(--ink, #1e261d);
        text-decoration: none;
        transition: 0.15s ease;
    }

    .back-arrow-btn:hover {
        background: var(--paper, #f4f5ee);
        border-color: var(--muted, #546050);
    }

    .membership-period {
        margin-top: 14px;
        padding: 14px;
        border: 1px solid var(--line, #d9ded2);
        border-radius: 10px;
        background: var(--paper, #f4f5ee);
    }

    .membership-period-head,
    .membership-dates {
        display: flex;
        align-items: center;
    }

    .membership-period-head {
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .membership-period-head > div,
    .membership-dates > div:not(.membership-date-arrow) {
        display: grid;
        gap: 3px;
    }

    .membership-period-head span,
    .membership-dates span {
        color: var(--muted, #546050);
        font-size: 12px;
    }

    .membership-period-head strong,
    .membership-dates time {
        font-size: 14px;
        font-weight: 700;
    }

    .membership-dates {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        gap: 10px;
        align-items: end;
        padding-top: 12px;
        border-top: 1px solid var(--line, #d9ded2);
    }

    .membership-date-arrow {
        color: var(--muted, #546050);
        padding-bottom: 1px;
    }

    .membership-empty {
        border-top: 1px solid var(--line, #d9ded2);
        padding-top: 12px;
        font-size: 13px;
    }

    @media (max-width: 480px) {
        .membership-dates {
            grid-template-columns: minmax(0, 1fr);
        }

        .membership-date-arrow {
            display: none;
        }
    }
</style>
@endsection