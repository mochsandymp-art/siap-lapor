<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Menampilkan halaman profil masyarakat
    public function index()
    {
        $user = auth()->user();

        return view('masyarakat.profil.index', compact('user'));
    }

    // Memperbarui profil masyarakat
    public function update(Request $request)
    {
        $user = auth()->user();

        // Validasi data profil
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        // Menyimpan perubahan ke database
        $user->update($validated);

        // Kembali ke halaman profil
        return redirect()
            ->route('masyarakat.profil.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
