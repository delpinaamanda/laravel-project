<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Riwayat;

class RiwayatController extends Controller
{
    /**
     * Tampilkan daftar pegawai dari tabel Riwayat
     */
    public function index()
    {
        $pegawai = Riwayat::orderBy('created_at', 'desc')->get();
        return view('laravel-examples.user-management', compact('pegawai'));
    }

    /**
     * Tampilkan form tambah pegawai
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Simpan data pegawai baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:riwayats,email',
            'jabatan' => 'required|string|max:255',
            'unit'    => 'required|string|max:255',
        ]);

        Riwayat::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'jabatan' => $request->jabatan,
            'unit'    => $request->unit,
            'aksi'    => 'Tambah',
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail & riwayat aktivitas satu pegawai
     * Dapat difilter berdasarkan tanggal/bulan/tahun
     */
    public function show(Request $request, $id)
    {
        $pegawai = Riwayat::findOrFail($id);

        $tanggal = $request->tanggal;
        $bulan   = $request->bulan;
        $tahun   = $request->tahun;

        $riwayat = Riwayat::query()
            ->where('name', $pegawai->name)
            ->when($tanggal, fn($q) => $q->whereDate('created_at', $tanggal))
            ->when($bulan, fn($q) => $q->whereMonth('created_at', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('created_at', $tahun))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pegawai.show', compact('pegawai', 'riwayat', 'tanggal', 'bulan', 'tahun'));
    }

    /**
     * Form edit data pegawai
     */
    public function edit($id)
    {
        $pegawai = Riwayat::findOrFail($id);
        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Update data pegawai
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:riwayats,email,' . $id,
            'jabatan' => 'required|string|max:255',
            'unit'    => 'required|string|max:255',
        ]);

        $pegawai = Riwayat::findOrFail($id);
        $pegawai->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'jabatan' => $request->jabatan,
            'unit'    => $request->unit,
            'aksi'    => 'Edit',
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    /**
     * Hapus data pegawai
     */
    public function destroy($id)
    {
        $pegawai = Riwayat::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil dihapus!');
    }
}
