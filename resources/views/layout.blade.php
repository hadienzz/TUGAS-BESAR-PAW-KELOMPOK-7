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
                @foreach ([
                    ['dashboard', 'dashboard', 'Ringkasan'],
                    ['members.index', 'members.*', 'Member'],
                    ['attendances.index', 'attendances.*', 'Check-in kehadiran'],
                    ['packages.index', 'packages.*', 'Paket membership'],
                    ['foods.index', 'foods.*', 'Katalog makanan'],
                    ['reports.index', 'reports.*', 'Laporan pendapatan'],
                    ['profile.edit', 'profile.*', 'Profil gym'],
                    ['interview.edit', 'interview.*', 'Catatan wawancara'],
                ] as [$routeName, $pattern, $label])
                    <a href="{{ route($routeName) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="account">
                <div>{{ auth()->user()->name }}</div>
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
