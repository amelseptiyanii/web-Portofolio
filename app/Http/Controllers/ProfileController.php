<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::latest()->get();
        return view('profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('profiles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'username' => 'required',
            'foto_profil' => 'required|image',
            'ringkasan_bio' => 'required',
            'visi_profesional' => 'required',
            'misi_profesional' => 'required',
            'location' => 'required',
            'date_of_birth' => 'required|date',
        ]);

        $path = $request->file('foto_profil')->store('profiles', 'public');

        Profile::create([
            'user_id' => $request->user_id,
            'username' => $request->username,
            'foto_profil' => $path,
            'ringkasan_bio' => $request->ringkasan_bio,
            'visi_profesional' => $request->visi_profesional,
            'misi_profesional' => $request->misi_profesional,
            'location' => $request->location,
            'date_of_birth' => $request->date_of_birth,
        ]);

        return redirect()->route('profiles.index')->with('success', 'Profile created');
    }

    public function edit(Profile $profile)
    {
        return view('profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $request->validate([
            'username' => 'required',
            'foto_profil' => 'nullable|image',
            'ringkasan_bio' => 'required',
            'visi_profesional' => 'required',
            'misi_profesional' => 'required',
            'location' => 'required',
            'date_of_birth' => 'required|date',
        ]);

        if ($request->hasFile('foto_profil')) {
            Storage::disk('public')->delete($profile->foto_profil);
            $profile->foto_profil = $request->file('foto_profil')->store('profiles', 'public');
        }

        $profile->update([
            'username' => $request->username,
            'ringkasan_bio' => $request->ringkasan_bio,
            'visi_profesional' => $request->visi_profesional,
            'misi_profesional' => $request->misi_profesional,
            'location' => $request->location,
            'date_of_birth' => $request->date_of_birth,
        ]);

        return redirect()->route('profiles.index')->with('success', 'Profile updated');
    }

    public function destroy(Profile $profile)
    {
        Storage::disk('public')->delete($profile->foto_profil);
        $profile->delete();

        return redirect()->route('profiles.index')->with('success', 'Profile deleted');
    }
}