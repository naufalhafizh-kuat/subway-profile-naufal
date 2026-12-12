<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::first();

        return view('admin.profile.edit', compact('profile'));
    }

    // Create (jika belum ada) sekaligus Update (jika sudah ada)
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:150'],
            'about' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:100'],
            'operating_hours' => ['required', 'string', 'max:100'],
        ]);

        $profile = CompanyProfile::first();
        $profile ? $profile->update($data) : CompanyProfile::create($data);

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    public function destroy()
    {
        CompanyProfile::query()->delete();

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil perusahaan dihapus. Website memakai teks bawaan sampai profil diisi lagi.');
    }
}
