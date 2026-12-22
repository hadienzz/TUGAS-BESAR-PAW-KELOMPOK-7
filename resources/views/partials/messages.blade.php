@if (session('success'))
    <div class="notice success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="notice danger" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="notice danger" role="alert">
        <strong>Periksa isian berikut.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
