@extends('layout')
@section('title', 'Catatan wawancara')
@section('content')
<header class="page-head">
    <div><h1>Catatan wawancara</h1><p>Isi berdasarkan jawaban narasumber. Pertanyaan 1–5 tercakup di profil gym.</p></div>
    <a class="button" href="{{ route('profile.edit') }}">Buka profil gym</a>
</header>
<form class="form-stack" method="post" action="{{ route('interview.update') }}">
    @csrf
    @method('PUT')
    @foreach (['B. Proses bisnis saat ini' => [6, 7, 8, 9, 10], 'C. Identifikasi permasalahan' => [11, 12, 13, 14]] as $section => $numbers)
        <fieldset class="panel form-stack" @disabled(auth()->user()->isOwner())>
            <legend>{{ $section }}</legend>
            @foreach ($numbers as $number)
                <label>{{ $number }}. {{ \App\Models\GymProfile::QUESTIONS[$number] }}
                    <textarea name="answers[{{ $number }}]" rows="3" maxlength="2000">{{ old("answers.$number", $profile->interview_answers[$number] ?? '') }}</textarea>
                </label>
            @endforeach
        </fieldset>
    @endforeach
    @if(auth()->user()->isStaff())<button class="button primary" type="submit">Simpan catatan wawancara</button>@endif
</form>
@endsection
