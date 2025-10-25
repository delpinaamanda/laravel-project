<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;

    protected $table = 'riwayat'; // nama tabel

    protected $fillable = [
        'name',
        'jabatan',
        'unit',
        'aksi',
    ];

    /**
     * 🔹 Scope untuk filter tanggal, bulan, dan tahun
     * Bisa digunakan di controller: Riwayat::filterTanggal($tanggal, $bulan, $tahun)->get();
     */
    public function scopeFilterTanggal($query, $tanggal = null, $bulan = null, $tahun = null)
    {
        return $query
            ->when($tanggal, fn($q) => $q->whereDay('created_at', $tanggal))
            ->when($bulan, fn($q) => $q->whereMonth('created_at', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('created_at', $tahun));
    }
}
