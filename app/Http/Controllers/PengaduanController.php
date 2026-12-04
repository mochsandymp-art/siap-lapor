<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    // Menampilkan formulir pengaduan
    public function create()
    {
        return view('masyarakat.pengaduan.create');
    }

    // Menyimpan pengaduan ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'isi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')
                ->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'isi' => $request->isi,
            'lokasi' => $request->lokasi,
            'foto' => $foto,
            'status' => 'Baru',
        ]);

        return redirect()
            ->route('masyarakat.home')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }

    // Menampilkan riwayat pengaduan masyarakat
    public function index(Request $request)
    {
        // Mengambil pengaduan milik pengguna yang login
        $baseQuery = Pengaduan::where('user_id', auth()->id());

        // Menghitung statistik pengaduan
        $totalPengaduan = (clone $baseQuery)->count();

        $menunggu = (clone $baseQuery)
            ->whereIn('status', ['Baru', 'Menunggu'])
            ->count();

        $diproses = (clone $baseQuery)
            ->where('status', 'Diproses')
            ->count();

        $selesai = (clone $baseQuery)
            ->where('status', 'Selesai')
            ->count();

        $ditolak = (clone $baseQuery)
            ->where('status', 'Ditolak')
            ->count();

        // Filter berdasarkan status
        $filter = $request->query('status');

        $statusValid = ['Baru', 'Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

        $pengaduans = (clone $baseQuery)
            ->when(
                in_array($filter, $statusValid),
                function ($query) use ($filter) {
                    if ($filter === 'Menunggu') {
                        $query->whereIn('status', ['Baru', 'Menunggu']);
                    } else {
                        $query->where('status', $filter);
                    }
                }
            )
            ->latest()
            ->get();

        return view('masyarakat.pengaduan.index', compact(
            'pengaduans',
            'totalPengaduan',
            'menunggu',
            'diproses',
            'selesai',
            'ditolak',
            'filter'
        ));
    }

    // Menampilkan detail pengaduan masyarakat
    public function show($id)
    {
        $pengaduan = Pengaduan::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('masyarakat.pengaduan.show', compact('pengaduan'));
    }
}
