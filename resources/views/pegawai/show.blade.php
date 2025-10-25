@extends('layouts.user_type.auth')

@section('content')
<div class="container mt-4">

    <h4 class="mb-3">Detail Pegawai</h4>

    <!-- Info Pegawai -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">{{ $pegawai->name }}</h5>
            {{-- <p class="card-text mb-1"><strong>Jabatan:</strong> {{ $pegawai->jabatan }}</p> --}}
            <p class="card-text mb-1"><strong>Unit Kerja:</strong> {{ $pegawai->unit }}</p>
            {{-- <p class="card-text"><strong>ID Pegawai:</strong> {{ $pegawai->id }}</p> --}}

            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary btn-sm mt-2">
                ← Kembali ke Daftar Pegawai
            </a>
        </div>
    </div>

    <!-- Filter Riwayat -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Filter Riwayat Aktivitas</strong>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('pegawai.show', $pegawai->id) }}" class="row g-3">
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal }}" class="form-control">
                {{-- {{-- </div>
                <div class="col-md-4">
                    <label for="bulan" class="form-label">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select">
                        <option value="">-- Semua Bulan --</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tahun" class="form-label">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select">
                        <option value="">-- Semua Tahun --</option>
                        @for ($y = 2023; $y <= date('Y'); $y++)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option> 
                        @endfor
                    </select> --}}
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <strong>Riwayat Aktivitas Pegawai</strong>
        </div>
        <div class="card-body">
            @if($riwayat->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $r)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $r->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $r->jam_masuk }}</td>
                                    <td>{{ $r->jam_pulang ?? '-' }}</td> <!-- ✅ ubah jadi jam pulang -->
                                    <td>{{ $r->unit }}</td>
                                    <td>
                                        {{-- <span class="badge bg-{{ $r->aksi == 'Tambah' ? 'success' : ($r->aksi == 'Edit' ? 'warning' : 'danger') }}">
                                            {{ $r->aksi }}
                                        </span> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-muted mb-0">Belum ada data riwayat untuk pegawai ini.</p>
            @endif
        </div>
    </div>
</div>
@endsection
