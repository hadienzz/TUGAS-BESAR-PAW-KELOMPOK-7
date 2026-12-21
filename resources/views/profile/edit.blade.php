@extends('layout')
@section('title', 'Profil gym')
@section('content')
<header class="page-head"><div><h1>Profil gym</h1><p>Identitas usaha dan layanan yang ditawarkan.</p></div></header>
<div class="dashboard-grid">
    <form class="panel form-stack" method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')
        <fieldset @disabled(auth()->user()->isOwner()) class="form-stack">
        <label>Nama gym <input name="name" value="{{ old('name', $profile->name) }}" placeholder="Nama usaha" maxlength="120" required></label>
        <label>Pemilik atau pengelola <input name="owner" value="{{ old('owner', $profile->owner) }}" placeholder="Nama pemilik atau pengelola" maxlength="120" required></label>
        <div class="field-grid">
            <label>Mulai beroperasi <input type="date" name="opened_on" value="{{ old('opened_on', $profile->opened_on?->toDateString()) }}" max="{{ today()->toDateString() }}" required></label>
            <label>Jumlah staf <input type="number" name="staff_count" value="{{ old('staff_count', $profile->staff_count) }}" placeholder="5" min="0" max="10000" required></label>
        </div>

        @php
            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            $hours = [];
            for ($h = 0; $h < 24; $h++) {
                $hours[] = sprintf('%02d', $h);
            }
            $minutes = [];
            for ($m = 0; $m < 60; $m++) {
                $minutes[] = sprintf('%02d', $m);
            }
        @endphp

        <div class="hours-picker-wrap is-locked">
            <div class="hours-picker-head">
                <span>Jam operasional</span>
                <div class="hours-actions">
                    <small id="hours_preview_badge">{{ old('operational_hours', $profile->operational_hours) ?: 'Senin · 06:00 - 22:59' }}</small>
                    <button type="button" class="button ghost hours-lock-btn" id="hours_lock_toggle" aria-pressed="true" @disabled(auth()->user()->isOwner())>Edit</button>
                </div>
            </div>

            <div class="wheel-grid">
                <div class="wheel-col">
                    <div class="wheel-label">Hari</div>
                    <div class="wheel-box" data-wheel="day">
                        <div class="wheel-indicator"></div>
                        <ul class="wheel-list">
                            @foreach ($days as $day)
                                <li class="wheel-item" data-value="{{ $day }}">{{ $day }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="wheel-col">
                    <div class="wheel-label">Buka</div>
                    <div class="wheel-split">
                        <div class="wheel-box" data-wheel="openHour">
                            <div class="wheel-indicator"></div>
                            <ul class="wheel-list">
                                @foreach ($hours as $hour)
                                    <li class="wheel-item" data-value="{{ $hour }}">{{ $hour }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="wheel-box" data-wheel="openMin">
                            <div class="wheel-indicator"></div>
                            <ul class="wheel-list">
                                @foreach ($minutes as $minute)
                                    <li class="wheel-item" data-value="{{ $minute }}">{{ $minute }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="wheel-col">
                    <div class="wheel-label">Tutup</div>
                    <div class="wheel-split">
                        <div class="wheel-box" data-wheel="closeHour">
                            <div class="wheel-indicator"></div>
                            <ul class="wheel-list">
                                @foreach ($hours as $hour)
                                    <li class="wheel-item" data-value="{{ $hour }}">{{ $hour }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="wheel-box" data-wheel="closeMin">
                            <div class="wheel-indicator"></div>
                            <ul class="wheel-list">
                                @foreach ($minutes as $minute)
                                    <li class="wheel-item" data-value="{{ $minute }}">{{ $minute }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" id="operational_hours_input" name="operational_hours" value="{{ old('operational_hours', $profile->operational_hours) }}" maxlength="120">
        </div>

        <label>Layanan gym (opsional) <textarea name="services" rows="4" maxlength="2000" placeholder="Contoh, latihan beban dan personal trainer">{{ old('services', $profile->services) }}</textarea></label>
        @if(auth()->user()->isStaff())<button class="button primary" type="submit">Simpan profil</button>@endif
        </fieldset>
    </form>
    <section class="panel">
        <div class="section-head"><h2>Member terdaftar</h2><a href="{{ route('members.index') }}">{{ $memberCount }} member</a></div>
        <div class="expiry-row"><span>Jam operasional</span><strong>{{ $profile->formatted_operational_hours }}</strong></div>
        <div class="section-head section-gap"><h2>Paket tersedia</h2><a href="{{ route('packages.index') }}">Kelola</a></div>
        @forelse ($packages as $package)
            <div class="expiry-row"><span>{{ $package->name }} · {{ $package->duration_days }} hari</span><strong>Rp{{ number_format($package->price, 0, ',', '.') }}</strong></div>
        @empty
            <p class="empty">Belum ada paket yang tersedia.</p>
        @endforelse
    </section>
</div>

<style>
    .hours-picker-wrap {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 12px;
        border-radius: 12px;
        background: rgba(148, 163, 184, 0.08);
        border: 1px solid rgba(148, 163, 184, 0.22);
    }
    .hours-picker-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }
    .hours-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .hours-picker-head small {
        padding: 3px 8px;
        border-radius: 999px;
        background: rgba(100, 116, 139, 0.18);
        font-weight: 600;
    }
    .hours-lock-btn {
        padding: 4px 10px;
        font-size: 0.78rem;
    }
    .hours-picker-wrap.is-locked .wheel-grid {
        pointer-events: none;
        opacity: 0.72;
        filter: saturate(0.75);
    }
    .wheel-grid {
        display: grid;
        grid-template-columns: 1.15fr 1fr 1fr;
        gap: 10px;
    }
    .wheel-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4px;
    }
    .wheel-col {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .wheel-label {
        font-size: 0.78rem;
        opacity: 0.75;
        text-align: center;
    }
    .wheel-box {
        position: relative;
        height: 120px;
        border-radius: 10px;
        background: rgba(100, 116, 139, 0.12);
        border: 1px solid rgba(148, 163, 184, 0.2);
        overflow: hidden;
        overscroll-behavior: contain;
        touch-action: pan-y;
    }
    .wheel-indicator {
        position: absolute;
        left: 4px;
        right: 4px;
        top: 50%;
        height: 36px;
        transform: translateY(-50%);
        border-radius: 8px;
        background: rgba(148, 163, 184, 0.24);
        border: 1px solid rgba(148, 163, 184, 0.35);
        pointer-events: none;
        z-index: 2;
    }
    .wheel-list {
        list-style: none;
        margin: 0;
        padding: 42px 0;
        height: 100%;
        overflow-y: auto;
        scroll-snap-type: y mandatory;
        scroll-behavior: smooth;
        overscroll-behavior: contain;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }
    .wheel-list::-webkit-scrollbar {
        display: none;
    }
    .wheel-item {
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        scroll-snap-align: center;
        scroll-snap-stop: always;
        font-size: 0.88rem;
        opacity: 0.45;
        cursor: pointer;
        user-select: none;
        transition: opacity 0.15s ease, font-weight 0.15s ease;
    }
    .wheel-item.is-selected {
        opacity: 1;
        font-weight: 600;
    }
</style>

<script>
    (function () {
        const input = document.getElementById('operational_hours_input');
        const badge = document.getElementById('hours_preview_badge');
        const wrap = document.querySelector('.hours-picker-wrap');
        const lockBtn = document.getElementById('hours_lock_toggle');
        const boxes = document.querySelectorAll('.wheel-box');
        if (!input || !boxes.length) return;

        let isLocked = !@json($errors->has('operational_hours'));

        function applyLockState() {
            if (!wrap || !lockBtn) return;
            wrap.classList.toggle('is-locked', isLocked);
            lockBtn.textContent = isLocked ? 'Edit' : 'Simpan';
            lockBtn.setAttribute('aria-pressed', String(isLocked));
        }

        if (lockBtn) {
            lockBtn.addEventListener('click', () => {
                isLocked = !isLocked;
                applyLockState();
            });
        }
        applyLockState();

        const itemHeight = 36;
        const state = { day: 'Senin', openHour: '06', openMin: '00', closeHour: '22', closeMin: '59' };

        const initial = (input.value || '').trim();
        const dayMatch = initial.match(/^(Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu)/i);
        const timeMatches = initial.match(/\b(\d{2}):(\d{2})\b/g) || [];
        if (dayMatch) state.day = dayMatch[1].charAt(0).toUpperCase() + dayMatch[1].slice(1).toLowerCase();
        if (timeMatches[0]) [state.openHour, state.openMin] = timeMatches[0].split(':');
        if (timeMatches[1]) [state.closeHour, state.closeMin] = timeMatches[1].split(':');

        function updateOutput() {
            const text = `${state.day} · ${state.openHour}:${state.openMin} - ${state.closeHour}:${state.closeMin}`;
            input.value = text;
            if (badge) badge.textContent = text;
        }

        boxes.forEach((box) => {
            const key = box.dataset.wheel;
            const list = box.querySelector('.wheel-list');
            const items = Array.from(list.querySelectorAll('.wheel-item'));
            const startIdx = Math.max(0, items.findIndex((el) => el.dataset.value === state[key]));
            let isProgrammatic = false;
            let wheelAccum = 0;
            let scrollTimer = null;

            list.scrollTop = startIdx * itemHeight;

            function syncSelection() {
                const idx = Math.min(items.length - 1, Math.max(0, Math.round(list.scrollTop / itemHeight)));
                items.forEach((el, i) => el.classList.toggle('is-selected', i === idx));
                state[key] = items[idx].dataset.value;
                updateOutput();
            }

            function moveTo(idx) {
                const clamped = Math.min(items.length - 1, Math.max(0, idx));
                isProgrammatic = true;
                list.scrollTo({ top: clamped * itemHeight, behavior: 'smooth' });
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(() => {
                    isProgrammatic = false;
                    syncSelection();
                }, 140);
            }

            list.addEventListener('wheel', (e) => {
                if (isLocked) return;
                e.preventDefault();
                wheelAccum += e.deltaY;
                const threshold = key.endsWith('Min') ? 65 : 45;
                if (Math.abs(wheelAccum) < threshold) return;
                const step = wheelAccum > 0 ? 1 : -1;
                wheelAccum = 0;
                moveTo(Math.round(list.scrollTop / itemHeight) + step);
            }, { passive: false });

            list.addEventListener('scroll', () => {
                if (isLocked || isProgrammatic) return;
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(() => moveTo(Math.round(list.scrollTop / itemHeight)), 120);
            }, { passive: true });

            items.forEach((el, i) => el.addEventListener('click', () => {
                if (!isLocked) moveTo(i);
            }));
            syncSelection();
        });
    })();
</script>
@endsection
