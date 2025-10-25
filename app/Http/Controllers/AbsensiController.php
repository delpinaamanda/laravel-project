<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    public function index()
    {
        // Ambil semua data absensi terbaru
        $absensi = Absensi::latest()->get();

        // Kirim data ke view 'absensi.blade.php'
        return view('absensi', compact('absensi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'unit_kerja' => 'required|string|max:100',
        ]);

        // Cek apakah user sudah absen masuk hari ini
        $existing = Absensi::where('nama', $request->nama)
            ->whereDate('created_at', today())
            ->first();

        if (!$existing) {
            // Jika belum ada, maka catat jam masuk
            Absensi::create([
                'nama' => $request->nama,
                'unit_kerja' => $request->unit_kerja,
                'jam_masuk' => now()->format('H:i:s'),
            ]);
            return redirect()->back()->with('success', 'Absensi masuk berhasil dicatat!');
        } else {
            // Jika sudah ada jam masuk tapi belum ada jam pulang
            if (is_null($existing->jam_pulang)) {
                $existing->update(['jam_pulang' => now()->format('H:i:s')]);
                return redirect()->back()->with('success', 'Absensi pulang berhasil dicatat!');
            } else {
                return redirect()->back()->with('info', 'Anda sudah absen masuk dan pulang hari ini.');
            }
        }
    }
}
