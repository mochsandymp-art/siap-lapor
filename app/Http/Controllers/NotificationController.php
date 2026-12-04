<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Menampilkan notifikasi masyarakat
    public function index()
    {
        $notifications = auth()->user()
            ->notifications()
            ->with('pengaduan')
            ->latest()
            ->get();

        return view('masyarakat.notifikasi.index', compact('notifications'));
    }

    // Menandai notifikasi sudah dibaca
    public function read($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->update([
            'dibaca' => true,
        ]);

        return redirect()->route('masyarakat.notifikasi.index');
    }
}
