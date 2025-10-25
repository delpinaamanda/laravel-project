<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Absensi extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'absensi';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama',
        'hari',
        'tanggal_absen',
        'jam_masuk',
        'keterangan',
    ];

    // Event: otomatis isi keterangan ketika menyimpan data baru
    protected static function booted()
    {
        static::creating(function ($absensi) {
            // Waktu kerja acuan (misal jam 08:00)
            $jamKerja = Carbon::createFromTime(8, 0, 0);

            // Jika jam masuk ada, cek keterlambatan
            if ($absensi->jam_masuk) {
                $jamMasuk = Carbon::parse($absensi->jam_masuk);
                $absensi->keterangan = $jamMasuk->gt($jamKerja) ? 'Terlambat' : 'Tepat Waktu';
            } else {
                $absensi->keterangan = 'Belum Absen';
            }
        });
    }

//     // (Opsional) accessor biar tampil jam dalam format HH:MM
//     public function getJamMasukAttribute($value)
//     {
//         return $value ? Carbon::parse($value)->format('H:i') : '-';
//     }

//     public function getJamPulangAttribute($value)
//     {
//         return $value ? Carbon::parse($value)->format('H:i') : '-';
//     }
// }
}