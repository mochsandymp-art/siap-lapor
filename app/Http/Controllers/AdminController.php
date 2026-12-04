<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Notification;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard Admin
    public function dashboard()
    {
        $pengaduans = Pengaduan::latest()->get();

        $totalPengaduan = Pengaduan::count();

        $pengaduanBaru = Pengaduan::where('status', 'Baru')->count();

        $pengaduanDiproses = Pengaduan::where('status', 'Diproses')->count();

        $pengaduanSelesai = Pengaduan::where('status', 'Selesai')->count();

        return view('admin.dashboard', compact(
            'pengaduans',
            'totalPengaduan',
            'pengaduanBaru',
            'pengaduanDiproses',
            'pengaduanSelesai'
        ));
    }

    // Detail Pengaduan
    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load('user');

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    // Update Status Pengaduan
    public function update(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:Baru,Diproses,Selesai',
        ]);

        // Menyimpan status sebelumnya
        $statusLama = $pengaduan->status;

        // Memperbarui status pengaduan
        $pengaduan->update([
            'status' => $request->status,
        ]);

        // Membuat notifikasi jika status berubah
        if ($statusLama !== $request->status) {

            Notification::create([
                'user_id' => $pengaduan->user_id,
                'pengaduan_id' => $pengaduan->id,
                'judul' => 'Pembaruan Status Pengaduan',
                'pesan' => 'Status pengaduan "' . $pengaduan->judul .
                    '" telah berubah menjadi ' . $request->status . '.',
                'dibaca' => false,
            ]);
        }

        return redirect()
            ->route('admin.pengaduan.show', $pengaduan->id)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
