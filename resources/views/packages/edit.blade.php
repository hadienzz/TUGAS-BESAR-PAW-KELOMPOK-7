@extends('layout')
@section('title', 'Edit paket')
@section('content')
<header class="page-head">
    <div class="edit-head-left">
        <a class="back-arrow-btn" href="{{ route('packages.index') }}" aria-label="Kembali ke daftar paket" title="Kembali">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </a>
        <h1>Edit paket</h1>
    </div>
</header>

<form class="panel form-stack form-width edit-package-full" method="post" action="{{ route('packages.update', $package) }}">
    @method('PUT')
    @include('packages.fields')
    <div class="edit-package-submit">
        <button class="button primary" type="submit">Simpan perubahan</button>
    </div>
</form>

<style>
    .edit-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .edit-head-left h1 {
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

    .edit-package-full.panel,
    .edit-package-full.form-width {
        max-width: 100% !important;
        width: 100% !important;
        min-height: calc(100vh - 190px);
        padding: 28px 32px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .edit-package-submit {
        margin-top: auto;
        padding-top: 8px;
    }
</style>
@endsection