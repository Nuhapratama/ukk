<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $siswa = $user->siswa;
        return view('siswa.profil', compact('user', 'siswa'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'telepon'      => 'nullable|string|max:20',
            'alamat'       => 'nullable|string',
            'password'     => 'nullable|min:6|confirmed',
        ]);

        $user->update([
            'nama_lengkap' => $request->nama_lengkap,
            'telepon'      => $request->telepon,
            'alamat'       => $request->alamat,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
