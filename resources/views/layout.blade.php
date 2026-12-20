<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ringkasan') · Metamorgana Fitness</title>
    <link rel="stylesheet" href="{{ asset('gym.css') }}">
</head>
<body>
<a class="skip" href="#content">Lewati ke konten</a>
@auth
    <div class="shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark" aria-hidden="true"></span> Metamorgana Fitness</a>
            <nav aria-label="Menu utama">
                @if(auth()->user()->isMember())
                    <a href="{{ route('dashboard') }}" aria-current="page">Membership saya</a>
                @else
                @foreach ([
                    ['dashboard', 'dashboard', 'Ringkasan', false],
                    ['members.index', 'members.*', 'Member', false],
                    ['attendances.index', 'attendances.*', 'Check-in kehadiran', false],
                    ['packages.index', 'packages.*', 'Paket membership', false],
                    ['renewals.index', 'renewals.*', 'Perpanjangan', false],
                    ['foods.index', 'foods.*', 'Katalog makanan', false],
                    ['reports.index', 'reports.*', 'Laporan pendapatan', true],
                    ['profile.edit', 'profile.*', 'Profil gym', false],
                    ['interview.edit', 'interview.*', 'Catatan wawancara', false],
                ] as [$routeName, $pattern, $label, $ownerOnly])
                    @if(! $ownerOnly || auth()->user()->isOwner())
                        <a href="{{ route($routeName) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                    @endif
                @endforeach
                @endif
            </nav>
            <div class="account">
                <div>{{ auth()->user()->name }}<small>{{ ucfirst(auth()->user()->role) }}</small></div>
                <form action="{{ route('logout') }}" method="post">@csrf<button type="submit">Keluar</button></form>
            </div>
        </aside>
        <main id="content" class="workspace">
            @include('partials.messages')
            @yield('content')
        </main>
    </div>
@else
    <main id="content" class="login-layout">
        @yield('content')
    </main>
@endauth
</body>
</html>