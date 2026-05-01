<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravolt\Indonesia\Models\Province;

class ProfileUserController extends Controller
{
    // Menampilkan halaman profil
    public function showProfile()
    {
        $user = auth()->user(); // Mengambil user yang sedang login
        $provinces = Province::orderBy('name')->get();
        return view('user.profileUser.profileUser', compact('user', 'provinces'));
    }

    // Mengupdate data profil user
    public function updateProfile(Request $request)
    {
        $request->validate([
            'photo' => 'nullable|image',
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user = auth()->user();

        $data = [
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'provinsi' => $request->provinsi,
            'email' => $request->email,
        ];

        // upload foto profil
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(
                public_path('storage/profil'),
                $fileName
            );

            $data['profile_picture'] = $fileName;
        }

        $user->update($data);

        return redirect()
            ->route('user.profile')
            ->with('success', 'Profile updated successfully.');
    }
}
