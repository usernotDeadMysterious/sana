<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ArtistController extends Controller
{
    public function index()
    {
        return Inertia::render('Artists/Index', [
            'artists' => Artist::latest()->paginate(10)
        ]);
    }

    public function create()
    {
        return Inertia::render('Artists/Create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:150',
        'age' => 'required|integer',
        'gender' => 'required',
        'qualification' => 'required|string|max:150',
        'contact' => 'required|string|max:20',
        'current_status' => 'required',
        'cv_path' => 'nullable|file|mimes:pdf,doc,docx',
        'profile_photo_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->all();

    // 🔥 FIX FOR SET COLUMN
    if (isset($data['certification']) && is_array($data['certification'])) {
        $data['certification'] = implode(',', $data['certification']);
    }

    if ($request->hasFile('cv_path')) {
        $data['cv_path'] = $request->file('cv_path')->store('cvs', 'public');
    }

    if ($request->hasFile('profile_photo_path')) {
        $data['profile_photo_path'] = $request->file('profile_photo_path')->store('profiles', 'public');
    }

    Artist::create($data);

    return redirect('/artists');
}

    public function show(Artist $artist)
    {
        return Inertia::render('Artists/Show', [
            'artist' => $artist
        ]);
    }

    public function edit(Artist $artist)
    {
        return Inertia::render('Artists/Edit', [
            'artist' => $artist
        ]);
    }

  public function update(Request $request, Artist $artist)
{
    $request->validate([
        'name' => 'required|string|max:150',
        'age' => 'required|integer',
        'gender' => 'required',
        'qualification' => 'required|string|max:150',
        'contact' => 'required|string|max:20',
        'current_status' => 'required',
        'cv_path' => 'nullable|file|mimes:pdf,doc,docx',
        'profile_photo_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->all();

    // ✅ Fix MySQL SET column (certification)
    if (isset($data['certification']) && is_array($data['certification'])) {
        $data['certification'] = implode(',', $data['certification']);
    }

    // ✅ Handle CV upload
    if ($request->hasFile('cv_path')) {
        $data['cv_path'] = $request->file('cv_path')->store('cvs', 'public');
    }

    // ✅ Handle Profile Photo upload
    if ($request->hasFile('profile_photo_path')) {
        $data['profile_photo_path'] = $request->file('profile_photo_path')->store('profiles', 'public');
    }

    $artist->update($data);

    return redirect('/artists');
}

    public function destroy(Artist $artist)
    {
        $artist->delete();

        return redirect()->route('artists.index');
    }
}