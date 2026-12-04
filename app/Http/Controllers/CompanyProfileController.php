<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'about' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function index()
    {
        $profiles = CompanyProfile::latest()->get();
        return view('admin.profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.profiles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('profiles', 'public');
        }

        CompanyProfile::create($data);
        return redirect()->route('admin.profiles.index')->with('success', 'Profil berhasil ditambahkan');
    }

    public function edit(CompanyProfile $profile)
    {
        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(Request $request, CompanyProfile $profile)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('logo')) {
            if ($profile->logo) Storage::disk('public')->delete($profile->logo);
            $data['logo'] = $request->file('logo')->store('profiles', 'public');
        }

        $profile->update($data);
        return redirect()->route('admin.profiles.index')->with('success', 'Profil berhasil diupdate');
    }

    public function destroy(CompanyProfile $profile)
    {
        if ($profile->logo) Storage::disk('public')->delete($profile->logo);
        $profile->delete();
        return redirect()->route('admin.profiles.index')->with('success', 'Profil berhasil dihapus');
    }
}