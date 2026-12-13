<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;

class ProfileController extends Controller
{
    public function show() { return view('profile.show', ['user' => auth()->user()]); }

    public function update(ProfileRequest $r)
    {
        $r->user()->update($r->validated());

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
