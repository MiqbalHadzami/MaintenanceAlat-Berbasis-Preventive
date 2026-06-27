<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Petani;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        return view('pelanggan.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::guard('web')->user();

        $request->validate([
            'name'   => 'required|string|max:100',
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'name'   => $request->name,
            'no_hp'  => $request->no_hp,
            'alamat' => $request->alamat,
        ];

        // Handle File Upload
        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $path = $request->file('foto')->store('profile_photos', 'public');
            $data['foto'] = $path;
        }

        // Update User
        $user->update($data);

        // Update corresponding Petani profile
        $petani = Petani::where('id_user', $user->id)->first();
        if ($petani) {
            $petani->update([
                'nama_petani' => $request->name,
                'no_hp'       => $request->no_hp,
                'alamat'      => $request->alamat,
            ]);
        }

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
