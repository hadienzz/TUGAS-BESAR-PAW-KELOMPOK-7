<?php

namespace App\Http\Controllers;

use App\Models\GymProfile;
use App\Models\Member;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GymProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', [
            'profile' => GymProfile::current(),
            'memberCount' => Member::count(),
            'packages' => Package::where('is_available', true)->orderBy('duration_days')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'owner' => ['required', 'string', 'max:120'],
            'opened_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'staff_count' => ['required', 'integer', 'between:0,10000'],
            'operational_hours' => ['nullable', 'string', 'max:120'],
            'services' => ['nullable', 'string', 'max:2000'],
        ]);

        if (array_key_exists('operational_hours', $data)) {
            $trimmed = trim((string) $data['operational_hours']);
            $data['operational_hours'] = $trimmed !== '' ? $trimmed : null;
        }

        GymProfile::current()->fill($data)->save();

        return to_route('profile.edit')->with('success', 'Profil gym disimpan.');
    }

    public function interview(): View
    {
        return view('profile.interview', ['profile' => GymProfile::current()]);
    }

    public function updateInterview(Request $request): RedirectResponse
    {
        $rules = ['answers' => ['required', 'array:6,7,8,9,10,11,12,13,14']];

        foreach (GymProfile::QUESTIONS as $number => $question) {
            $rules["answers.$number"] = ['nullable', 'string', 'max:2000'];
        }

        $data = $request->validate($rules);
        $profile = GymProfile::current();
        $profile->interview_answers = array_replace($profile->interview_answers ?? [], $data['answers']);
        $profile->save();

        return to_route('interview.edit')->with('success', 'Catatan wawancara disimpan.');
    }
}
